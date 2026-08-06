<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

/**
 * The OPD scheduling engine.
 *
 * Responsibilities:
 *  - Generate free/busy slots for a doctor on a given day.
 *  - Enforce business rules: no appointments in the past, no out-of-hours
 *    bookings, no double booking for the same doctor.
 *  - Allocate the next token number for a doctor/day.
 *  - Suggest the next available slot when the requested one is taken.
 */
class AppointmentSchedulerService
{
    public const DAY_MAP = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];

    /**
     * Validate a booking request against hard business rules.
     *
     * @throws ValidationException when the request violates a rule
     */
    public function validateBooking(
        Doctor $doctor,
        string $date,
        string $startTime,
        int $durationMinutes = 15,
        ?int $ignoreAppointmentId = null
    ): void {
        $dateObj = Carbon::parse($date);

        // Rule 1: never book in the past
        if ($dateObj->isBefore(today())) {
            throw ValidationException::withMessages([
                'appointment_date' => 'Appointments cannot be booked for a past date.',
            ]);
        }

        $start = Carbon::parse($date . ' ' . $startTime);
        $end = $start->copy()->addMinutes($durationMinutes);

        // Rule 2: a same-day booking must be in the future
        if ($start->isPast()) {
            throw ValidationException::withMessages([
                'start_time' => 'Cannot book an appointment at a time that has already passed.',
            ]);
        }

        // Rule 3: doctor must work that day
        $workDays = $doctor->work_days ?? [];
        if (!empty($workDays) && !in_array($dateObj->dayOfWeekIso, $workDays)) {
            throw ValidationException::withMessages([
                'appointment_date' => "Dr. {$doctor->name} is not available on {$dateObj->format('l')}.",
            ]);
        }

        // Rule 4: booking must fall inside the doctor's working window
        $workStart = Carbon::parse($date . ' ' . $doctor->work_start);
        $workEnd = Carbon::parse($date . ' ' . $doctor->work_end);
        if ($start->lt($workStart) || $end->gt($workEnd)) {
            throw ValidationException::withMessages([
                'start_time' => 'Booking falls outside the doctor\'s working hours ('
                    . substr($doctor->work_start, 0, 5) . ' – ' . substr($doctor->work_end, 0, 5) . ').',
            ]);
        }

        // Rule 5: no overlapping booking for the same doctor
        $conflict = $this->activeBookings($doctor, $date)
            ->when($ignoreAppointmentId, fn ($collection) => $collection->reject(fn ($a) => $a->id === $ignoreAppointmentId))
            ->first(function (Appointment $existing) use ($start, $end) {
                $existingStart = Carbon::parse($existing->appointment_date->format('Y-m-d') . ' ' . $existing->start_time);
                $existingEnd = $existingStart->copy()->addMinutes($existing->duration_minutes);

                return $start->lt($existingEnd) && $end->gt($existingStart);
            });

        if ($conflict) {
            $suggestion = $this->nextAvailableSlot($doctor, $date, $durationMinutes);
            $suggestText = $suggestion
                ? $suggestion['date'] . ' at ' . $suggestion['start']
                : 'no free slot within 14 days';

            throw ValidationException::withMessages([
                'start_time' => 'This time slot is already booked. Suggested next free slot: ' . $suggestText,
            ]);
        }
    }

    /**
     * Build the full slot grid for a doctor on a date.
     * Each slot: ['start', 'end', 'label', 'available', 'appointment_id']
     */
    public function slotsFor(Doctor $doctor, string $date): array
    {
        $workStart = Carbon::parse($date . ' ' . $doctor->work_start);
        $workEnd = Carbon::parse($date . ' ' . $doctor->work_end);
        $minutes = (int) $doctor->slot_minutes ?: 15;

        $booked = Appointment::query()
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $date)
            ->whereIn('status', [
                Appointment::STATUS_BOOKED,
                Appointment::STATUS_ARRIVED,
                Appointment::STATUS_IN_CONSULT,
            ])
            ->orderBy('start_time')
            ->get();

        $slots = [];
        $cursor = $workStart->copy();
        while ($cursor->lt($workEnd)) {
            $slotEnd = $cursor->copy()->addMinutes($minutes);
            $appointment = $booked->first(function (Appointment $a) use ($cursor, $slotEnd) {
                $aStart = Carbon::parse($a->appointment_date->format('Y-m-d') . ' ' . $a->start_time);
                $aEnd = $aStart->copy()->addMinutes($a->duration_minutes);
                return $cursor->lt($aEnd) && $slotEnd->gt($aStart);
            });

            $slots[] = [
                'start' => $cursor->format('H:i'),
                'end' => $slotEnd->format('H:i'),
                'label' => $cursor->format('H:i') . ' – ' . $slotEnd->format('H:i'),
                'available' => $appointment === null,
                'appointment_id' => $appointment?->id,
            ];
            $cursor = $slotEnd;
        }

        return $slots;
    }

    /**
     * Find the earliest free slot for a doctor on (or after) a date, honouring
     * the FULL requested duration — the suggested slot must not overlap a later
     * appointment even when it spans multiple grid cells.
     */
    public function nextAvailableSlot(Doctor $doctor, string $date, int $durationMinutes = 15): ?array
    {
        $durationMinutes = $durationMinutes ?: (int) $doctor->slot_minutes ?: 15;
        $cursor = Carbon::parse($date);

        for ($i = 0; $i < 14; $i++) {
            $day = $cursor->copy()->addDays($i);
            $workDays = $doctor->work_days ?? [];
            if (!empty($workDays) && !in_array($day->dayOfWeekIso, $workDays)) {
                continue;
            }

            $dayStr = $day->format('Y-m-d');
            $workEnd = Carbon::parse($dayStr . ' ' . $doctor->work_end);
            $dayBookings = $this->activeBookings($doctor, $dayStr);

            foreach ($this->slotsFor($doctor, $dayStr) as $slot) {
                if (!$slot['available']) {
                    continue;
                }

                $start = Carbon::parse($dayStr . ' ' . $slot['start']);
                $end = $start->copy()->addMinutes($durationMinutes);

                // For today, only future slots count
                if ($day->isToday() && $start->isPast()) {
                    continue;
                }
                // The full requested window must fit inside working hours
                if ($end->gt($workEnd)) {
                    continue;
                }
                // The full requested window must not overlap any existing booking
                if ($this->overlaps($dayBookings, $start, $end)) {
                    continue;
                }

                return $slot + ['date' => $dayStr];
            }
        }

        return null;
    }

    /**
     * True when [start, end) overlaps any active booking in the collection.
     */
    private function overlaps(\Illuminate\Support\Collection $bookings, CarbonInterface $start, CarbonInterface $end): bool
    {
        return $bookings->contains(function (Appointment $existing) use ($start, $end) {
            $existingStart = Carbon::parse($existing->appointment_date->format('Y-m-d') . ' ' . $existing->start_time);
            $existingEnd = $existingStart->copy()->addMinutes($existing->duration_minutes);

            return $start->lt($existingEnd) && $end->gt($existingStart);
        });
    }

    /**
     * Next token number for a doctor on a date (1-based).
     */
    public function nextToken(Doctor $doctor, string $date): int
    {
        $max = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $date)
            ->whereNotNull('token_no')
            ->max('token_no');

        return (int) $max + 1;
    }

    /**
     * Active (non-cancelled/completed) bookings for a doctor on a date.
     */
    private function activeBookings(Doctor $doctor, string $date): \Illuminate\Support\Collection
    {
        return Appointment::query()
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $date)
            ->whereIn('status', [
                Appointment::STATUS_BOOKED,
                Appointment::STATUS_ARRIVED,
                Appointment::STATUS_IN_CONSULT,
            ])
            ->orderBy('start_time')
            ->get();
    }
}
