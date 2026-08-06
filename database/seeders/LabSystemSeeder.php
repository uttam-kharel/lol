<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SequenceDefinition;
use App\Models\ReferenceRange;
use App\Models\TestParameter;
use App\Models\Patient;
use App\Models\LabOrder;
use App\Models\Sample;
use App\Models\Finding;
use App\Models\NavigationItem;
use App\Models\Test;
use App\Models\TestDepartment;
use App\Models\TestGroup;
use App\Services\ReferenceRangeService;
use App\Services\DeltaAnalysisService;
use App\Services\LabNumberService;
use Carbon\Carbon;

/**
 * Seeds the laboratory system primitives:
 *  - a lab-order number sequence definition
 *  - realistic multi-parameter test panels (CBC, FBS) with per-parameter
 *    gender/age reference ranges — the relational test → parameter → range
 *    structure used by the findings entry, flags and delta analysis
 *  - a Delta Analysis sidebar item
 *  - 3 repeat visits for a demo patient so delta analysis has real trends
 *
 * Everything is idempotent (firstOrCreate / updateOrCreate) so re-running
 * `make setup` or `db:seed` is safe.
 */
class LabSystemSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSequenceDefinitions();
        $this->ensurePanels();
        $this->seedReferenceRanges();
        $this->seedDeltaAnalysisNavItem();
        $this->seedDeltaHistory();
    }

    private function seedSequenceDefinitions(): void
    {
        SequenceDefinition::firstOrCreate(
            ['entity' => 'lab_order', 'name' => 'Lab Order Number'],
            [
                'prefix'       => 'L',
                'length'       => 8,
                'step'         => 1,
                'next_value'   => 1,
                'reset_period' => 'yearly',
                'reset_key'    => now()->format('Y'),
                'active'       => true,
            ]
        );
    }

    /**
     * Build realistic multi-parameter panels on the existing demo tests so the
     * reference ranges and delta history have real parameters to attach to.
     */
    private function ensurePanels(): void
    {
        $hematology = TestDepartment::firstOrCreate(['name' => 'Hematology']);
        $biochemistry = TestDepartment::firstOrCreate(['name' => 'Biochemistry']);
        $routine = TestGroup::firstOrCreate(['name' => 'Routine']);

        // ── Complete Blood Count (CBC) panel ──
        $cbc = Test::updateOrCreate(
            ['name' => 'Complete Blood Count (CBC)'],
            [
                'department_id' => $hematology->id,
                'group_id'      => $routine->id,
                'unit'          => 'See parameters',
                'method'        => 'Automated Haematology Analyzer',
                'default_price' => 400,
                'result_type'   => 'numeric',
                'decimal_precision' => 1,
                'show_flag'     => true,
                'delta_deviation' => 15,
            ]
        );

        // Replace the single combined parameter with the real CBC panel.
        // Remove findings referencing the old parameters first (FK safety).
        $oldCbcParams = TestParameter::where('test_id', $cbc->id)->pluck('id');
        Finding::whereIn('test_parameter_id', $oldCbcParams)->delete();
        TestParameter::where('test_id', $cbc->id)->delete();
        $cbcPanel = [
            ['name' => 'HAEMOGLOBIN',                   'unit' => 'gm/dl',      'order_index' => 1],
            ['name' => 'TOTAL LEUCOCYTE COUNT(TLC)',    'unit' => '/cumm',      'order_index' => 2],
            ['name' => 'NEUTROPHIL',                    'unit' => '%',          'order_index' => 3],
            ['name' => 'LYMPHOCYTE',                    'unit' => '%',          'order_index' => 4],
            ['name' => 'MONOCYTE',                      'unit' => '%',          'order_index' => 5],
            ['name' => 'EOSINOPHIL',                    'unit' => '%',          'order_index' => 6],
            ['name' => 'BASOPHIL',                      'unit' => '%',          'order_index' => 7],
            ['name' => 'RBC',                           'unit' => 'mill/cumm',  'order_index' => 8],
            ['name' => 'PCV',                           'unit' => '%',          'order_index' => 9],
            ['name' => 'MCV',                           'unit' => 'fl',         'order_index' => 10],
        ];
        foreach ($cbcPanel as $param) {
            TestParameter::firstOrCreate(
                ['test_id' => $cbc->id, 'name' => $param['name']],
                ['unit' => $param['unit'], 'order_index' => $param['order_index'], 'is_header' => false]
            );
        }

        // ── Fasting Blood Sugar (FBS) ──
        $fbs = Test::updateOrCreate(
            ['name' => 'Fasting Blood Sugar (FBS)'],
            [
                'department_id' => $biochemistry->id,
                'group_id'      => $routine->id,
                'unit'          => 'mg/dl',
                'method'        => 'GOD-POD End Point',
                'default_price' => 150,
                'result_type'   => 'numeric',
                'decimal_precision' => 1,
                'show_flag'     => true,
                'delta_deviation' => 20,
            ]
        );
        $oldFbsParams = TestParameter::where('test_id', $fbs->id)->pluck('id');
        Finding::whereIn('test_parameter_id', $oldFbsParams)->delete();
        TestParameter::where('test_id', $fbs->id)->delete();
        TestParameter::firstOrCreate(
            ['test_id' => $fbs->id, 'name' => 'GLUCOSE FASTING'],
            ['unit' => 'mg/dl', 'order_index' => 1, 'is_header' => false]
        );
    }

    private function seedReferenceRanges(): void
    {
        // Gender/age-specific ranges for common parameters (keyed by name)
        $ranges = [
            'HAEMOGLOBIN' => [
                ['gender' => 'Male',   'age_from' => 18, 'age_to' => 150, 'normal_low' => 13.5, 'normal_high' => 17.5, 'critical_low' => 6.0, 'critical_high' => 22.0, 'display_range' => '13.5-17.5 gm/dl', 'name' => 'Adult Male'],
                ['gender' => 'Female', 'age_from' => 18, 'age_to' => 150, 'normal_low' => 12.0, 'normal_high' => 15.5, 'critical_low' => 6.0, 'critical_high' => 20.0, 'display_range' => '12.0-15.5 gm/dl', 'name' => 'Adult Female'],
                ['gender' => 'Both',   'age_from' => 1,  'age_to' => 17,  'normal_low' => 11.0, 'normal_high' => 15.5, 'critical_low' => 5.0, 'critical_high' => 20.0, 'display_range' => '11.0-15.5 gm/dl', 'name' => 'Child'],
            ],
            'TOTAL LEUCOCYTE COUNT(TLC)' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 4000, 'normal_high' => 11000, 'critical_low' => 1000, 'critical_high' => 30000, 'display_range' => '4000-11000 /cumm', 'name' => 'All Ages'],
            ],
            'NEUTROPHIL' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 45, 'normal_high' => 75, 'critical_low' => 10, 'critical_high' => 95, 'display_range' => '45-75 %', 'name' => 'All Ages'],
            ],
            'LYMPHOCYTE' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 20, 'normal_high' => 45, 'critical_low' => 5, 'critical_high' => 90, 'display_range' => '20-45 %', 'name' => 'All Ages'],
            ],
            'MONOCYTE' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 2, 'normal_high' => 8, 'display_range' => '2-8 %', 'name' => 'All Ages'],
            ],
            'EOSINOPHIL' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 1, 'normal_high' => 6, 'display_range' => '1-6 %', 'name' => 'All Ages'],
            ],
            'BASOPHIL' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 0, 'normal_high' => 2, 'display_range' => '0-2 %', 'name' => 'All Ages'],
            ],
            'RBC' => [
                ['gender' => 'Male',   'age_from' => 18, 'age_to' => 150, 'normal_low' => 4.5, 'normal_high' => 5.9, 'display_range' => '4.5-5.9 mill/cumm', 'name' => 'Adult Male'],
                ['gender' => 'Female', 'age_from' => 18, 'age_to' => 150, 'normal_low' => 3.8, 'normal_high' => 5.2, 'display_range' => '3.8-5.2 mill/cumm', 'name' => 'Adult Female'],
            ],
            'PCV' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 36, 'normal_high' => 54, 'display_range' => '36-54 %', 'name' => 'All Ages'],
            ],
            'MCV' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 76, 'normal_high' => 96, 'display_range' => '76-96 fl', 'name' => 'All Ages'],
            ],
            'GLUCOSE FASTING' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 70, 'normal_high' => 110, 'critical_low' => 40, 'critical_high' => 400, 'display_range' => '70-110 mg/dl', 'name' => 'All Ages'],
            ],
        ];

        foreach ($ranges as $paramName => $defs) {
            $parameters = TestParameter::where('name', $paramName)->get();
            foreach ($parameters as $param) {
                foreach ($defs as $def) {
                    ReferenceRange::firstOrCreate(
                        [
                            'test_parameter_id' => $param->id,
                            'gender' => $def['gender'],
                            'age_from' => $def['age_from'],
                            'age_to' => $def['age_to'],
                        ],
                        [
                            'name' => $def['name'] ?? null,
                            'age_from_type' => 'Years',
                            'age_to_type' => 'Years',
                            'normal_low' => $def['normal_low'] ?? null,
                            'normal_high' => $def['normal_high'] ?? null,
                            'critical_low' => $def['critical_low'] ?? null,
                            'critical_high' => $def['critical_high'] ?? null,
                            'display_range' => $def['display_range'] ?? null,
                            'active' => true,
                        ]
                    );
                }
            }
        }
    }

    private function seedDeltaAnalysisNavItem(): void
    {
        NavigationItem::updateOrCreate(
            ['module_id' => 'investigation', 'label' => 'Delta Analysis'],
            [
                'href'        => '/modules/investigation/delta-analysis',
                'icon'        => 'M3 3v18h18M8 17v-5m4 5v-9m4 9v-3',
                'order_index' => 20,
            ]
        );
    }

    /**
     * Create repeat visits for a demo patient so delta analysis shows trends.
     */
    private function seedDeltaHistory(): void
    {
        // Idempotent: only seed the demo trend history once.
        if (LabOrder::where('bill_no', 'like', 'DELTA-%')->exists()) {
            return;
        }

        $patient = Patient::first();
        if (!$patient) {
            return;
        }

        $user = \App\Models\User::first();
        $refService = app(ReferenceRangeService::class);
        $deltaService = app(DeltaAnalysisService::class);
        $labNoService = app(LabNumberService::class);

        // The panels created in ensurePanels()
        $cbc = Test::where('name', 'Complete Blood Count (CBC)')->first();
        $glucose = Test::where('name', 'Fasting Blood Sugar (FBS)')->first();

        if (!$cbc && !$glucose) {
            return;
        }

        // Three visits over the past 6 weeks with drifting values
        $visits = [
            ['daysAgo' => 42, 'values' => ['HAEMOGLOBIN' => '13.2', 'TOTAL LEUCOCYTE COUNT(TLC)' => '8200', 'NEUTROPHIL' => '62', 'LYMPHOCYTE' => '28', 'MONOCYTE' => '5', 'EOSINOPHIL' => '3', 'BASOPHIL' => '1', 'RBC' => '4.4', 'PCV' => '40', 'MCV' => '82', 'GLUCOSE FASTING' => '95']],
            ['daysAgo' => 21, 'values' => ['HAEMOGLOBIN' => '11.8', 'TOTAL LEUCOCYTE COUNT(TLC)' => '9800', 'NEUTROPHIL' => '70', 'LYMPHOCYTE' => '22', 'MONOCYTE' => '4', 'EOSINOPHIL' => '2', 'BASOPHIL' => '1', 'RBC' => '4.1', 'PCV' => '37', 'MCV' => '84', 'GLUCOSE FASTING' => '128']],
            ['daysAgo' => 7,  'values' => ['HAEMOGLOBIN' => '10.9', 'TOTAL LEUCOCYTE COUNT(TLC)' => '12300', 'NEUTROPHIL' => '78', 'LYMPHOCYTE' => '16', 'MONOCYTE' => '3', 'EOSINOPHIL' => '2', 'BASOPHIL' => '1', 'RBC' => '3.9', 'PCV' => '34', 'MCV' => '85', 'GLUCOSE FASTING' => '158']],
        ];

        foreach ($visits as $i => $visit) {
            $order = LabOrder::create([
                'lab_no'       => $labNoService->next('lab_order'),
                'patient_id'   => $patient->id,
                'bill_no'      => 'DELTA-' . str_pad((string) ($i + 1), 5, '0', STR_PAD_LEFT),
                'bill_date'    => Carbon::now()->subDays($visit['daysAgo'])->setTime(9, 0),
                'referred_by'  => 'Dr. SHARAD PANTHI',
                'patient_type' => 'GEN',
                'patient_from' => 'OP',
            ]);

            $tests = collect([$cbc, $glucose])->filter();
            foreach ($tests as $test) {
                $sample = Sample::create([
                    'lab_order_id' => $order->id,
                    'test_id'      => $test->id,
                    'specimen_type'=> $test->name === $cbc?->name ? 'EDTA' : 'Serum',
                    'status'       => 'Verified',
                    'collected_by' => $user?->id,
                    'collected_at' => Carbon::now()->subDays($visit['daysAgo'])->setTime(9, 15),
                ]);

                foreach ($test->parameters as $param) {
                    if ($param->is_header || !isset($visit['values'][$param->name])) {
                        continue;
                    }

                    $value = (string) $visit['values'][$param->name];
                    $ageYears = (int) preg_replace('/\D/', '', $patient->age ?? '0');
                    $range = $refService->resolveFor($param, $patient->gender, $ageYears);
                    $flag = $refService->flag($value, $range);

                    // Delta vs the previous visit's value for the same parameter
                    $previous = Finding::query()
                        ->whereHas('sample', fn ($q) => $q->whereHas('labOrder', fn ($l) => $l->where('patient_id', $patient->id)))
                        ->where('test_parameter_id', $param->id)
                        ->whereNotNull('result_value')
                        ->orderByDesc('entered_at')
                        ->first();

                    $computed = $deltaService->compute($value, $previous);

                    Finding::create([
                        'sample_id'           => $sample->id,
                        'test_parameter_id'   => $param->id,
                        'reference_range_id'  => $range?->id,
                        'normal_low'          => $range?->normal_low,
                        'normal_high'         => $range?->normal_high,
                        'critical_low'        => $range?->critical_low,
                        'critical_high'       => $range?->critical_high,
                        'display_range'       => $range?->display_range,
                        'result_value'        => $value,
                        'flag'                => $flag,
                        'abnormal'            => $refService->isAbnormal($flag),
                        'delta_deviation_value'=> $computed['deviation'],
                        'delta_previous'      => $computed['previous'],
                        'entered_by'          => $user?->id,
                        'entered_at'          => Carbon::now()->subDays($visit['daysAgo'])->setTime(10, 0),
                    ]);
                }
            }
        }
    }
}
