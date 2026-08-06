<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Patient;

/**
 * The "smart queue" scoring engine.
 *
 * This is a transparent, explainable algorithm that ranks appointments by
 * clinical urgency. It is deliberately rule-based (no hidden black box):
 * every point a patient scores maps to a documented, auditable factor, so
 * staff can always explain *why* a patient was moved to the front of the
 * queue. The weights live in one place and can be tuned per hospital policy.
 *
 * Factors (max 100):
 *   - Critical lab finding on the last report            +40
 *   - Abnormal lab finding on the last report            +20
 *   - Follow-up appointment already overdue              +10
 *   - Patient is elderly (>= 65) or child (< 5)          +10
 *   - Delta-analysis significant change on last finding  +10
 *   - Waiting longer than 60 minutes                     +5
 *   - Booked as Urgent/Critical priority                 +10/+20
 */
class SmartQueueService
{
    use \App\Services\Concerns\FindsLatestFinding;

    /**
     * Score a single appointment (0-100).
     */
    public function score(Appointment $appointment): int
    {
        return min(100, array_sum(array_column($this->factors($appointment), 'points')));
    }

    /**
     * Explainable factor breakdown for a single appointment.
     *
     * Each factor is ['label' => string, 'points' => int] so the UI can show
     * staff *why* a patient was ranked where they were (algorithm transparency).
     */
    public function factors(Appointment $appointment): array
    {
        $factors = [];
        $add = function (string $label, int $points) use (&$factors) {
            $factors[] = ['label' => $label, 'points' => $points];
        };

        $patient = $appointment->patient;

        // ── Clinical urgency from the last lab report ──
        $last = $this->lastFinding($patient);
        if ($last) {
            $flag = $last->flag;
            if ($flag === 'Critical' || $flag === 'critical') {
                $add('Critical finding on last report', 40);
            } elseif ($flag === 'Abnormal' || $flag === 'High' || $flag === 'Low' || $flag === 'abnormal') {
                $add('Abnormal finding on last report', 20);
            }

            if ((float) $last->delta_deviation_value > 0) {
                $add('Significant delta change detected', 10);
            }
        }

        // ── Follow-up already overdue ──
        if ($appointment->type === 'Follow-up'
            && $patient->followUps()->pending()->whereDate('due_date', '<', today())->exists()) {
            $add('Overdue follow-up', 10);
        }

        // ── Age risk bands ──
        $ageYears = $this->ageYears($patient);
        if ($ageYears !== null && ($ageYears >= 65 || $ageYears < 5)) {
            $add($ageYears >= 65 ? 'Elderly patient (65+)' : 'Child under 5', 10);
        }

        // ── Wait time on the day of visit ──
        if ($appointment->appointment_date->isToday()) {
            $start = \Carbon\Carbon::parse($appointment->appointment_date->format('Y-m-d') . ' ' . $appointment->start_time);
            $waitMinutes = max(0, (int) now()->diffInMinutes($start, false) * -1);
            if ($waitMinutes > 60) {
                $add('Waiting over an hour', 5);
            }
        }

        // ── Explicit priority ──
        if ($appointment->priority === 'Critical') {
            $add('Marked Critical', 20);
        } elseif ($appointment->priority === 'Urgent') {
            $add('Marked Urgent', 10);
        }

        return $factors;
    }

    /**
     * Rank a collection of appointments by descending score.
     *
     * Factors are computed once per appointment and the score is derived from
     * them, so rank() never runs the breakdown twice.
     */
    public function rank(iterable $appointments): array
    {
        $ranked = [];
        foreach ($appointments as $appointment) {
            $factors = $this->factors($appointment);
            $ranked[] = [
                'appointment' => $appointment,
                'score' => min(100, array_sum(array_column($factors, 'points'))),
                'factors' => $factors,
            ];
        }

        usort($ranked, fn ($a, $b) => $b['score'] <=> $a['score']);

        return $ranked;
    }

    private function ageYears(Patient $patient): ?int
    {
        if (empty($patient->age)) {
            return null;
        }
        preg_match('/(\d+(?:\.\d+)?)/', $patient->age, $m);
        if (!isset($m[1])) {
            return null;
        }
        $value = (float) $m[1];
        $type = strtoupper(substr(trim(preg_replace('/\d/', '', $patient->age)), 0, 1));
        return match ($type) {
            'D' => (int) ($value / 365),
            'M' => (int) ($value / 12),
            default => (int) $value,
        };
    }
}
