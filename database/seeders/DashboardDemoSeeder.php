<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\Sample;
use Carbon\Carbon;

/**
 * Enriches the demo database so every dashboard card shows live data:
 *  - appointments across all lifecycle statuses (Booked → Completed / No Show / Cancelled)
 *  - patients with an insurance scheme (govt / private) + unpaid scheme orders
 *  - IP and ER lab orders (feeds the ADT movement cards)
 *  - follow-ups (pending / overdue / completed)
 *  - a mix of paid / unpaid bills (feeds the billing dashboard)
 *
 * Everything is idempotent — safe to re-run with `php artisan db:seed`.
 */
class DashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::orderBy('id')->get();
        if ($patients->isEmpty()) {
            return;
        }

        $doctors = Doctor::where('active', true)->get();
        if ($doctors->isEmpty()) {
            return;
        }

        $user = \App\Models\User::first();

        // ── 1. Give some patients an insurance scheme ─────────────────────
        $schemes = ['GOVT', 'SOCIAL SECURITY', 'PRIVATE INS'];
        foreach ($patients->take(3) as $i => $p) {
            if (empty($p->scheme)) {
                $p->update(['scheme' => $schemes[$i % count($schemes)]]);
            }
        }

        // ── 2. Appointments across all statuses (today + near future) ─────
        $statuses = [
            Appointment::STATUS_BOOKED,
            Appointment::STATUS_ARRIVED,
            Appointment::STATUS_IN_CONSULT,
            Appointment::STATUS_COMPLETED,
            Appointment::STATUS_NO_SHOW,
            Appointment::STATUS_CANCELLED,
        ];

        foreach ($patients as $i => $patient) {
            // Skip patients who already have an appointment (idempotent).
            if (Appointment::where('patient_id', $patient->id)->exists()) {
                continue;
            }

            $doctor = $doctors[$i % $doctors->count()];
            $dayOffset = intdiv($i, 6); // spread over a few days
            $status = $statuses[$i % count($statuses)];
            $time = sprintf('%02d:%02d', 9 + ($i % 8), ($i * 13) % 60);

            $appt = Appointment::create([
                'patient_id'        => $patient->id,
                'doctor_id'         => $doctor->id,
                'appointment_date'  => today()->addDays($dayOffset),
                'start_time'        => $time,
                'duration_minutes'  => 15,
                'type'              => $i % 3 === 0 ? 'Follow-up' : 'New',
                'priority'          => $i % 5 === 0 ? 'Urgent' : 'Normal',
                'status'            => $status,
                'token_no'          => $i + 1,
                'reason'            => ['Fever & cough', 'Routine check-up', 'Headache', 'Follow-up sugar', 'Chest pain', 'Abdominal pain'][$i % 6],
                'created_by'        => $user?->id,
            ]);

            // Completed appointments generate a follow-up automatically.
            if ($status === Appointment::STATUS_COMPLETED) {
                FollowUp::create([
                    'patient_id'      => $patient->id,
                    'doctor_id'       => $doctor->id,
                    'appointment_id'  => $appt->id,
                    'due_date'        => today()->addDays($i % 5 === 0 ? -2 : 14), // some overdue
                    'reason'          => 'Review lab results',
                    'status'          => $i % 4 === 0 ? FollowUp::STATUS_COMPLETED : FollowUp::STATUS_PENDING,
                    'completed_at'    => $i % 4 === 0 ? now() : null,
                ]);
            }
        }

        // ── 3. IP + ER lab orders (feeds ADT movement) ─────────────────────
        $tests = \App\Models\Test::orderBy('id')->take(4)->get();
        $counter = 0;
        foreach ($patients as $i => $patient) {
            // Skip if this patient already has an IP/ER order (idempotent).
            $hasIpEr = LabOrder::where('patient_id', $patient->id)
                ->whereIn('patient_from', ['IP', 'ER'])->exists();
            if ($hasIpEr) {
                continue;
            }

            // Only add IP/ER orders for half the patients to keep it realistic.
            if ($i % 2 === 0) {
                $from = $i % 4 === 0 ? 'ER' : 'IP';
                $order = LabOrder::create([
                    'lab_no'        => 'L' . (27000000 + $counter++),
                    'patient_id'    => $patient->id,
                    'bill_no'       => 'BL-' . (20000 + $counter),
                    'bill_date'     => Carbon::now()->subDays($i % 6)->setTime(10, 30),
                    'referred_by'   => ['Dr. Self', 'Dr. SHARAD PANTHI', 'Dr. Reeta KC'][$i % 3],
                    'patient_type'  => $from,
                    'patient_from'  => $from,
                ]);

                foreach ($tests->take(1 + ($i % 2)) as $test) {
                    $sampleStatus = $i % 3 === 0 ? 'Verified' : ($i % 3 === 1 ? 'Finding Entered' : 'Collected');
                    $sample = Sample::create([
                        'lab_order_id'  => $order->id,
                        'test_id'       => $test->id,
                        'specimen_type' => 'Blood',
                        'status'        => $sampleStatus,
                        'collected_by'  => $user?->id,
                        'collected_at'  => $sampleStatus === 'Collected' ? null : Carbon::now()->subDays($i % 6)->setTime(10, 45),
                    ]);

                    if ($sampleStatus === 'Verified') {
                        \App\Models\Verification::create([
                            'sample_id'     => $sample->id,
                            'verified_by'   => $user?->id,
                            'verified_at'   => Carbon::now()->subDays($i % 6)->setTime(11, 0),
                            'status'        => 'Verified',
                        ]);
                    }
                }
            }
        }

        // ── 3b. Give every patient real findings across 3 visits (feeds the
        //         delta-analysis charts — trends, flag distribution, deviation).
        //         Idempotent: skips patients who already have findings.
        $paramPool = \App\Models\TestParameter::where('is_header', false)
            ->whereNotNull('unit')->where('unit', '!=', '')
            ->orderBy('id')->get();

        $profiles = [
            // [test_id, [param_id => baseValue, ...]] — clinically plausible ranges
            1 => [6 => 13.5, 7 => 7800, 8 => 62, 9 => 30, 13 => 4.8, 14 => 42, 19 => 280000],
            2 => [16 => 92],
            3 => [25 => 190, 26 => 130, 27 => 42, 28 => 120],
            10 => [24 => 5.4],
            11 => [31 => 28, 32 => 0.9, 33 => 5.2],
            12 => [34 => 0.7, 35 => 0.2, 36 => 22, 37 => 24, 38 => 90, 39 => 7.1, 40 => 4.2],
        ];

        $counter2 = 1000000;
        foreach ($patients as $i => $patient) {
            $hasFindings = \App\Models\Finding::whereHas('sample.labOrder', fn ($q) => $q->where('patient_id', $patient->id))->exists();
            if ($hasFindings) {
                continue;
            }

            // Pick 2-3 profile tests per patient (rotate through the pool).
            $testIds = array_keys($profiles);
            $chosen = array_slice($testIds, ($i * 2) % count($testIds), 1 + ($i % 2));

            // Three visits spread over the last ~10 weeks.
            foreach (range(0, 2) as $visit) {
                $billDate = Carbon::now()->subWeeks(9 - $visit * 4)->setTime(9, 15);
                $order = LabOrder::create([
                    'lab_no'        => 'L' . (29000000 + $counter2++),
                    'patient_id'    => $patient->id,
                    'bill_no'       => 'BL-' . (30000 + $counter2),
                    'bill_date'     => $billDate,
                    'referred_by'   => ['Dr. SHARAD PANTHI', 'Dr. Reeta KC', 'Dr. Self'][($i + $visit) % 3],
                    'patient_type'  => 'OP',
                    'patient_from'  => 'OP',
                    'payment_method' => 'Cash',
                    'payment_status' => 'Paid',
                ]);

                foreach ($chosen as $testId) {
                    $test = \App\Models\Test::find($testId);
                    if (! $test) {
                        continue;
                    }

                    $sample = Sample::create([
                        'lab_order_id'  => $order->id,
                        'test_id'       => $test->id,
                        'specimen_type' => 'Blood',
                        'status'        => 'Verified',
                        'collected_by'  => $user?->id,
                        'collected_at'  => $billDate->copy()->addMinutes(40),
                    ]);

                    \App\Models\Verification::create([
                        'sample_id'     => $sample->id,
                        'verified_by'   => $user?->id,
                        'verified_at'   => $billDate->copy()->addHours(4),
                        'status'        => 'Verified',
                    ]);

                    foreach ($profiles[$testId] as $paramId => $base) {
                        // Realistic progression: trend drifts a little per visit,
                        // with an occasional spike so flags + significant deltas
                        // actually show up in the charts.
                        $drift = [0, 1.04 + ($i % 3) * 0.03, 1.09 + ($i % 2) * 0.06][$visit] ?? 1;
                        $spike = (($i + $visit) % 4 === 0) ? 1.22 : 1.0;
                        $value = round($base * $drift * $spike, $paramId === 19 || $paramId === 7 ? -3 : 1);

                        $range = \App\Models\ReferenceRange::where('test_parameter_id', $paramId)->first();
                        $finding = \App\Models\Finding::create([
                            'sample_id'          => $sample->id,
                            'test_parameter_id'  => $paramId,
                            'result_value'       => (string) $value,
                            'reference_range_id' => $range?->id,
                            'display_range'      => $range?->display_range,
                            'normal_low'         => $range?->normal_low,
                            'normal_high'        => $range?->normal_high,
                            'critical_low'       => $range?->critical_low,
                            'critical_high'      => $range?->critical_high,
                            'entered_by'         => $user?->id,
                            'entered_at'         => $billDate->copy()->addHours(3),
                        ]);

                        // Auto-flag against the resolved reference range.
                        if ($range) {
                            $flag = app(\App\Services\ReferenceRangeService::class)->flag($value, $range);
                            if ($flag && $flag !== 'Normal') {
                                $finding->update([
                                    'flag' => $flag,
                                    'abnormal' => true,
                                ]);
                            }
                        }
                    }
                }
            }
        }

        // ── 4. Mark some existing bills as paid (feeds billing dashboard) ──
        LabOrder::whereNull('payment_status')->orWhere('payment_status', 'Pending')
            ->get()
            ->each(function ($order, $i) {
                if ($i % 2 === 0) {
                    $order->update([
                        'payment_method' => ['Cash', 'Khalti', 'IME Pay', 'Card'][$i % 4],
                        'payment_status' => 'Paid',
                        'payment_ref'    => 'PAY-' . strtoupper(substr(md5($order->id . $i), 0, 8)),
                        'paid_amount'    => (float) $order->amount,
                        'paid_at'        => $order->bill_date?->addHours(2) ?? now(),
                    ]);
                }
            });
    }
}
