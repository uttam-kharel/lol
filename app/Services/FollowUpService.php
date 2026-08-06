<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;

/**
 * Follow-up recommendation engine.
 *
 * Uses the patient's latest lab report to recommend how soon a follow-up
 * visit should happen:
 *   - critical finding  -> 3 days
 *   - abnormal finding  -> 7 days
 *   - significant delta -> 14 days
 *   - otherwise         -> 30 days (routine)
 */
class FollowUpService
{
    use \App\Services\Concerns\FindsLatestFinding;

    /**
     * Recommended follow-up due date based on the latest lab finding.
     */
    public function recommendDueDate(Patient $patient, ?Doctor $doctor = null): array
    {
        $last = $this->lastFinding($patient);
        $days = 30;
        $reason = 'Routine follow-up';

        if ($last) {
            $flag = $last->flag;
            if ($flag === 'Critical' || $flag === 'critical') {
                $days = 3;
                $reason = 'Critical finding requires early review';
            } elseif ($flag === 'Abnormal' || $flag === 'High' || $flag === 'Low' || $flag === 'abnormal') {
                $days = 7;
                $reason = 'Abnormal finding warrants re-check';
            } elseif ((float) $last->delta_deviation_value > 0) {
                $days = 14;
                $reason = 'Significant change since previous result';
            }
        }

        return [
            'due_date' => today()->addDays($days),
            'days' => $days,
            'reason' => $reason,
            'doctor_id' => $doctor?->id,
        ];
    }

    /**
     * Create a follow-up from a completed appointment.
     */
    public function createFromAppointment(Appointment $appointment): FollowUp
    {
        $recommendation = $this->recommendDueDate($appointment->patient, $appointment->doctor);

        return FollowUp::create([
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id,
            'appointment_id' => $appointment->id,
            'due_date' => $recommendation['due_date'],
            'reason' => $recommendation['reason'],
            'status' => FollowUp::STATUS_PENDING,
            'notes' => 'Auto-scheduled from completed appointment #' . $appointment->token_no . ' (' . $appointment->slotLabel() . ').',
            'created_by' => auth()->id(),
        ]);
    }

    /**
     * Mark a follow-up as completed (idempotent).
     */
    public function complete(FollowUp $followUp): FollowUp
    {
        $followUp->update([
            'status' => FollowUp::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);

        return $followUp->fresh();
    }

}
