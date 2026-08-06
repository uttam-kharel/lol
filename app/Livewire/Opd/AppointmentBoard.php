<?php

namespace App\Livewire\Opd;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Services\AppointmentSchedulerService;
use App\Services\SearchService;
use App\Services\SmartQueueService;
use Carbon\Carbon;
use Livewire\Component;

class AppointmentBoard extends Component
{
    public $doctorId = null;
    public $date = '';
    public $view = 'grid'; // grid | queue

    // Booking form
    public $showBooking = false;
    public $patientQuery = '';
    public $patientId = null;
    public $startTime = '';
    public $duration = 15;
    public $type = 'New';
    public $priority = 'Normal';
    public $reason = '';

    public function mount()
    {
        $this->date = today()->format('Y-m-d');
        $this->doctorId = Doctor::where('active', true)->value('id');
    }

    public function prevDay()
    {
        $this->date = Carbon::parse($this->date)->subDay()->format('Y-m-d');
    }

    public function nextDay()
    {
        $this->date = Carbon::parse($this->date)->addDay()->format('Y-m-d');
    }

    public function today()
    {
        $this->date = today()->format('Y-m-d');
    }

    public function setView($view)
    {
        $this->view = in_array($view, ['grid', 'queue']) ? $view : 'grid';
    }

    public function openBooking($time = '')
    {
        $this->showBooking = true;
        $this->startTime = $time;
        $this->patientQuery = '';
        $this->patientId = null;
    }

    public function updatedPatientQuery()
    {
        $this->patientId = null;
    }

    public function selectPatient($id)
    {
        $this->patientId = $id;
        $this->patientQuery = Patient::find($id)?->name ?? '';
    }

    public function book()
    {
        $this->validate([
            'doctorId' => 'required|exists:doctors,id',
            'patientId' => 'required|exists:patients,id',
            'startTime' => 'required',
            'duration' => 'required|integer|min:5|max:120',
            'type' => 'required|in:New,Follow-up',
            'priority' => 'required|in:Normal,Urgent,Critical',
        ], [
            'patientId.required' => 'Search and select a patient first.',
            'patientId.exists' => 'Selected patient no longer exists — search again.',
            'startTime.required' => 'Pick a start time.',
        ]);

        $doctor = Doctor::findOrFail($this->doctorId);
        $scheduler = app(AppointmentSchedulerService::class);

        try {
            $scheduler->validateBooking($doctor, $this->date, $this->startTime, (int) $this->duration);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->setErrorBag($e->errors());
            return;
        }

        $token = $scheduler->nextToken($doctor, $this->date);

        Appointment::create([
            'patient_id' => $this->patientId,
            'doctor_id' => $doctor->id,
            'appointment_date' => $this->date,
            'start_time' => $this->startTime,
            'duration_minutes' => (int) $this->duration,
            'type' => $this->type,
            'priority' => $this->priority,
            'status' => Appointment::STATUS_BOOKED,
            'token_no' => $token,
            'reason' => $this->reason ?: null,
            'created_by' => auth()->id(),
        ]);

        $this->dispatch('show-toast', type: 'success', message: "Appointment booked — Token #{$token} for {$doctor->name}.");
        $this->showBooking = false;
        $this->reset('patientQuery', 'patientId', 'startTime', 'reason');
    }

    public function updateStatus($id, $status)
    {
        $allowed = [
            Appointment::STATUS_ARRIVED,
            Appointment::STATUS_IN_CONSULT,
            Appointment::STATUS_COMPLETED,
            Appointment::STATUS_CANCELLED,
            Appointment::STATUS_NO_SHOW,
        ];
        if (!in_array($status, $allowed)) {
            return;
        }

        $appointment = Appointment::with('followUp')->findOrFail($id);
        $appointment->update(['status' => $status]);

        // Auto-schedule a follow-up when a consultation completes
        if ($status === Appointment::STATUS_COMPLETED && !$appointment->followUp) {
            app(\App\Services\FollowUpService::class)->createFromAppointment($appointment->fresh());
            $this->dispatch('show-toast', type: 'success', message: 'Appointment completed. Follow-up scheduled automatically.');
        } else {
            $this->dispatch('show-toast', type: 'success', message: "Status updated to {$status}.");
        }
    }

    public function render()
    {
        $scheduler = app(AppointmentSchedulerService::class);
        $smartQueue = app(SmartQueueService::class);

        $doctors = Doctor::where('active', true)->orderBy('name')->get();
        $doctor = $this->doctorId ? $doctors->firstWhere('id', (int) $this->doctorId) : null;

        // NOTE: named $timeSlots — Livewire 3 reserves $slots for its SlotProxy,
        // which would shadow this array inside the component view.
        $timeSlots = $doctor ? $scheduler->slotsFor($doctor, $this->date) : [];
        $appointments = $doctor
            ? Appointment::with('patient')
                ->where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', $this->date)
                ->orderBy('start_time')
                ->get()
            : collect();

        // Smart-queue ranking of today's active appointments (score + sort)
        $ranked = $smartQueue->rank(
            $appointments->filter(fn ($a) => in_array($a->status, [
                Appointment::STATUS_BOOKED,
                Appointment::STATUS_ARRIVED,
                Appointment::STATUS_IN_CONSULT,
            ]))
        );

        $searchResults = $this->patientQuery !== ''
            ? app(SearchService::class)->patients($this->patientQuery, 8)
            : collect();

        // ── Dashboard stats for the selected doctor + date ──
        $statusCounts = Appointment::where('doctor_id', $doctor?->id)
            ->whereDate('appointment_date', $this->date)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $activeCount = $appointments->filter(fn ($a) => in_array($a->status, [
            Appointment::STATUS_BOOKED,
            Appointment::STATUS_ARRIVED,
            Appointment::STATUS_IN_CONSULT,
        ]))->count();

        $slotsCount = count($timeSlots);
        $capacityPercent = $slotsCount ? (int) round($activeCount / $slotsCount * 100) : 0;

        // Follow-up counts scoped to the selected doctor so the stats stay
        // consistent with the rest of the board (which is doctor-scoped).
        $followUpsDueToday = \App\Models\FollowUp::where('doctor_id', $doctor?->id)->dueToday()->count();
        $followUpsOverdue = \App\Models\FollowUp::where('doctor_id', $doctor?->id)->overdue()->count();
        $nextUp = $ranked[0] ?? null;

        return view('livewire.opd.appointment-board', [
            'doctors' => $doctors,
            'doctor' => $doctor,
            'timeSlots' => $timeSlots,
            'appointments' => $appointments,
            'ranked' => $ranked,
            'searchResults' => $searchResults,
            'statusCounts' => $statusCounts,
            'activeCount' => $activeCount,
            'slotsCount' => $slotsCount,
            'capacityPercent' => $capacityPercent,
            'followUpsDueToday' => $followUpsDueToday,
            'followUpsOverdue' => $followUpsOverdue,
            'nextUp' => $nextUp,
            'dateLabel' => Carbon::parse($this->date)->format('D, d M Y'),
            'isPastDate' => Carbon::parse($this->date)->isBefore(today()),
            'isToday' => Carbon::parse($this->date)->isToday(),
        ]);
    }
}
