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
        if (Appointment::count() > 10) {
            return; // already enriched
        }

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

        // ── 4. Mark some existing bills as paid (feeds billing dashboard) ──
        LabOrder::whereNull('payment_status')->orWhere('payment_status', 'Pending')
            ->get()
            ->each(function ($order, $i) {
                if ($i % 2 === 0) {
                    $order->update([
                        'payment_method' => ['Cash', 'Khalti', 'eSewa', 'Card'][$i % 4],
                        'payment_status' => 'Paid',
                        'payment_ref'    => 'PAY-' . strtoupper(substr(md5($order->id . $i), 0, 8)),
                        'paid_amount'    => (float) $order->amount,
                        'paid_at'        => $order->bill_date?->addHours(2) ?? now(),
                    ]);
                }
            });
    }
}
