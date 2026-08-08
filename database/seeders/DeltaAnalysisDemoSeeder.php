<?php

namespace Database\Seeders;

use App\Models\Finding;
use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\Sample;
use App\Models\Verification;
use App\Services\ReferenceRangeService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Seeds a large batch of patients with rich multi-visit findings so every
 * Delta Analysis chart has data to draw:
 *
 *   - Line chart    → 5 visits per patient, values drift per visit
 *   - Bar chart     → delta deviation vs the previous visit (some ±≥20%)
 *   - Doughnut      → flag distribution (Normal / Low / High / Critical)
 *
 * Condition profiles (diabetes, lipid, renal, hepatic, anemia, thyroid)
 * push parameters along clinically plausible trajectories, so trends,
 * significant deltas and abnormal flags all appear.
 *
 * Idempotent: patients carry a DELTA- prefixed UHID and are skipped when
 * they already exist — safe to re-run.
 */
class DeltaAnalysisDemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = \App\Models\User::first();

        // ------------------------------------------------------------------
        // 1. Condition profiles: param_id => base value (near mid-normal)
        // ------------------------------------------------------------------
        $profiles = [
            'diabetes' => [16 => 95, 24 => 5.2],
            'lipid'    => [25 => 185, 26 => 120, 27 => 48, 28 => 110],
            'renal'    => [31 => 28, 32 => 1.0, 33 => 5.2],
            'hepatic'  => [34 => 0.7, 36 => 28, 37 => 22, 38 => 90, 39 => 7.2, 40 => 4.3],
            'anemia'   => [6 => 14.0, 7 => 7800, 8 => 62, 9 => 30, 13 => 5.0, 14 => 45, 19 => 280000],
            'thyroid'  => [49 => 130, 50 => 8.5, 51 => 2.4],
        ];

        // Per-visit drift multiplier by condition (5 visits, oldest → newest).
        $trajectories = [
            'diabetes' => [1.0, 1.15, 1.35, 1.6, 1.9],        // glucose → High, HbA1c → High
            'lipid'    => [1.0, 1.1, 1.2, 1.3, 1.4],           // chol/TG/LDL → High
            'renal'    => [1.0, 1.25, 1.5, 1.7, 1.9],          // urea/creatinine → High
            'hepatic'  => [1.0, 1.8, 2.2, 1.6, 1.1],           // acute hepatitis → recover
            'anemia'   => [1.0, 0.9, 0.82, 0.75, 0.68],        // Hb → Low
            'thyroid'  => [1.0, 0.9, 0.8, 0.72, 0.65],         // T3/T4 → Low, TSH rises
        ];

        // TSH inverts against the other thyroid values.
        $invert = [51 => true];

        // Patients per condition (5 × 6 = 30 new patients).
        $names = [
            'Ramesh Karki', 'Sita Gurung', 'Bikash Shrestha', 'Mina Tamang', 'Dipesh Rai',
            'Sunita Magar', 'Hari Bahadur KC', 'Pratima Dhakal', 'Krishna Thapa', 'Anita Lama',
            'Rajesh Maharjan', 'Nirmala K.C.', 'Suman Acharya', 'Gita Bhandari', 'Prakash Joshi',
            'Sarita Adhikari', 'Nabin Poudel', 'Rekha Shrestha', 'Kiran Bhattarai', 'Menuka Basnet',
            'Sushil Shrestha', 'Laxmi Neupane', 'Arjun Ghimire', 'Puja Rijal', 'Sanjay Yadav',
            'Srijana Tamang', 'Binod Rana', 'Kamala Poudel', 'Nischal Shrestha', 'Indira Maharjan',
        ];

        $genders = ['M', 'F'];
        $ages = ['28Y', '34Y', '41Y', '45Y', '52Y', '38Y', '49Y', '56Y', '31Y', '43Y'];
        $phones = ['9800001001', '9800001002', '9800001003', '9800001004', '9800001005',
                   '9800001006', '9800001007', '9800001008', '9800001009', '9800001010'];

        $conditionList = array_keys($profiles);
        $labNoCounter = 30000000;
        $billNoCounter = 4000000;

        $refService = app(ReferenceRangeService::class);

        foreach ($names as $i => $name) {
            $condition = $conditionList[intdiv($i, 5)];
            $uhid = 'DELTA-' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT);
            $gender = $genders[$i % count($genders)];
            $ageYears = (int) substr($ages[$i % count($ages)], 0, -1);

            if (Patient::where('uhid', $uhid)->exists()) {
                continue; // already seeded — idempotent
            }

            $patient = Patient::create([
                'uhid'    => $uhid,
                'name'    => $name,
                'age'     => $ages[$i % count($ages)],
                'gender'  => $gender,
                'phone'   => $phones[$i % count($phones)],
                'address' => ['Kathmandu', 'Lalitpur', 'Bhaktapur', 'Pokhara', 'Chitwan'][$i % 5],
                'country' => 'NEPAL',
                'title'   => $gender === 'F' ? 'Mrs.' : 'Mr.',
                'first_name' => explode(' ', $name)[0],
                'last_name'  => explode(' ', $name)[1] ?? '',
            ]);

            $trajectory = $trajectories[$condition];
            $visitCount = 4 + ($i % 3); // 4-6 visits
            $latestVisit = $visitCount - 1;

            // The most recent visit's bill date is a few days ago.
            foreach (range(0, $visitCount - 1) as $visit) {
                $weeksAgo = 16 - $visit * 4;
                $billDate = Carbon::now()->subWeeks(max($weeksAgo, 1))->setTime(9, 15);

                $order = LabOrder::create([
                    'lab_no'         => 'L' . ($labNoCounter + $visit),
                    'patient_id'     => $patient->id,
                    'bill_no'        => 'BL-' . ($billNoCounter + $visit),
                    'bill_date'      => $billDate,
                    'referred_by'    => ['Dr. SHARAD PANTHI', 'Dr. Reeta KC', 'Dr. Self'][$i % 3],
                    'patient_type'   => 'OP',
                    'patient_from'   => 'OP',
                    'payment_method' => 'Cash',
                    'payment_status' => 'Paid',
                    'paid_amount'    => 800 + $visit * 100,
                    'paid_at'        => $billDate->copy()->addHours(2),
                ]);

                // Group the condition's parameters by their owning test so we
                // create one sample per test (a finding's parameter must belong
                // to the sample's test).
                $paramsByTest = collect($profiles[$condition])
                    ->keys()
                    ->map(fn ($id) => \App\Models\TestParameter::find($id))
                    ->filter()
                    ->groupBy(fn ($p) => $p->test_id);

                foreach ($paramsByTest as $testId => $params) {
                    $sample = Sample::create([
                        'lab_order_id'  => $order->id,
                        'test_id'       => $testId,
                        'specimen_type' => 'Blood',
                        'status'        => 'Verified',
                        'collected_by'  => $user?->id,
                        'collected_at'  => $billDate->copy()->addMinutes(40),
                    ]);

                    Verification::create([
                        'sample_id'   => $sample->id,
                        'verified_by' => $user?->id,
                        'verified_at' => $billDate->copy()->addHours(4),
                        'status'      => 'Verified',
                    ]);

                    foreach ($params as $param) {
                        $paramId = $param->id;
                        $base = $profiles[$condition][$paramId];
                        $multiplier = ($invert[$paramId] ?? false)
                            ? 1 / ($trajectory[$visit] ?? 1)
                            : ($trajectory[$visit] ?? 1);

                        // Small per-visit noise (±6%) plus an occasional spike so a
                        // few deltas cross the ±20% significance threshold.
                        $noise = 1 + (mt_rand(-60, 60) / 1000);
                        $spike = (($i + $visit) % 3 === 0 && $visit > 0) ? 1.18 : 1.0;
                        $value = round($base * $multiplier * $noise * $spike, in_array($paramId, [7, 19], true) ? -3 : 1);

                        $range = $refService->resolveFor($param, $gender, $ageYears);

                        $finding = Finding::create([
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

                        $flag = $refService->flag((string) $value, $range);
                        if ($flag !== 'Normal') {
                            $finding->update(['flag' => $flag, 'abnormal' => true]);
                        }
                    }
                }
            }

            $labNoCounter += $visitCount;
            $billNoCounter += $visitCount;
            echo "Seeded: {$patient->name} ({$uhid}) — {$condition}, {$visitCount} visits\n";
        }
    }
}
