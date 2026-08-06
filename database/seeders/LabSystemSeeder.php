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
 *  - 3-5 repeat visits for EVERY patient so delta analysis has real trends
 *    (anaemia, diabetes, lipid, thyroid and recovery storylines per patient)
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

        // ── Lipid Profile ──
        $lipid = Test::updateOrCreate(
            ['name' => 'Lipid Profile'],
            [
                'department_id' => $biochemistry->id,
                'group_id'      => $routine->id,
                'unit'          => 'See parameters',
                'method'        => 'Enzymatic Colorimetric',
                'default_price' => 800,
                'result_type'   => 'numeric',
                'decimal_precision' => 1,
                'show_flag'     => true,
                'delta_deviation' => 12,
            ]
        );
        $oldLipidParams = TestParameter::where('test_id', $lipid->id)->pluck('id');
        Finding::whereIn('test_parameter_id', $oldLipidParams)->delete();
        TestParameter::where('test_id', $lipid->id)->delete();
        $lipidPanel = [
            ['name' => 'TOTAL CHOLESTEROL', 'unit' => 'mg/dl', 'order_index' => 1],
            ['name' => 'TRIGLYCERIDES',     'unit' => 'mg/dl', 'order_index' => 2],
            ['name' => 'HDL CHOLESTEROL',   'unit' => 'mg/dl', 'order_index' => 3],
            ['name' => 'LDL CHOLESTEROL',   'unit' => 'mg/dl', 'order_index' => 4],
            ['name' => 'VLDL',              'unit' => 'mg/dl', 'order_index' => 5],
        ];
        foreach ($lipidPanel as $param) {
            TestParameter::firstOrCreate(
                ['test_id' => $lipid->id, 'name' => $param['name']],
                ['unit' => $param['unit'], 'order_index' => $param['order_index'], 'is_header' => false]
            );
        }

        // ── Thyroid Function Test (TFT) ──
        $tft = Test::updateOrCreate(
            ['name' => 'Thyroid Function Test (TFT)'],
            [
                'department_id' => $biochemistry->id,
                'group_id'      => $routine->id,
                'unit'          => 'See parameters',
                'method'        => 'CLIA',
                'default_price' => 1200,
                'result_type'   => 'numeric',
                'decimal_precision' => 2,
                'show_flag'     => true,
                'delta_deviation' => 25,
            ]
        );
        $oldTftParams = TestParameter::where('test_id', $tft->id)->pluck('id');
        Finding::whereIn('test_parameter_id', $oldTftParams)->delete();
        TestParameter::where('test_id', $tft->id)->delete();
        $tftPanel = [
            ['name' => 'T3',  'unit' => 'ng/dl',   'order_index' => 1],
            ['name' => 'T4',  'unit' => 'µg/dl',   'order_index' => 2],
            ['name' => 'TSH', 'unit' => 'µIU/ml',  'order_index' => 3],
        ];
        foreach ($tftPanel as $param) {
            TestParameter::firstOrCreate(
                ['test_id' => $tft->id, 'name' => $param['name']],
                ['unit' => $param['unit'], 'order_index' => $param['order_index'], 'is_header' => false]
            );
        }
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
            'TOTAL CHOLESTEROL' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 140, 'normal_high' => 200, 'critical_high' => 320, 'display_range' => '140-200 mg/dl', 'name' => 'All Ages'],
            ],
            'TRIGLYCERIDES' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 60, 'normal_high' => 160, 'critical_high' => 500, 'display_range' => '60-160 mg/dl', 'name' => 'All Ages'],
            ],
            'HDL CHOLESTEROL' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 40, 'normal_high' => 60, 'critical_low' => 25, 'display_range' => '40-60 mg/dl', 'name' => 'All Ages'],
            ],
            'LDL CHOLESTEROL' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 60, 'normal_high' => 130, 'critical_high' => 240, 'display_range' => '60-130 mg/dl', 'name' => 'All Ages'],
            ],
            'VLDL' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 10, 'normal_high' => 40, 'display_range' => '10-40 mg/dl', 'name' => 'All Ages'],
            ],
            'T3' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 80, 'normal_high' => 200, 'display_range' => '80-200 ng/dl', 'name' => 'All Ages'],
            ],
            'T4' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 5.0, 'normal_high' => 12.0, 'display_range' => '5.0-12.0 µg/dl', 'name' => 'All Ages'],
            ],
            'TSH' => [
                ['gender' => 'Both', 'age_from' => 0, 'age_to' => 150, 'normal_low' => 0.4, 'normal_high' => 4.5, 'critical_low' => 0.05, 'critical_high' => 20, 'display_range' => '0.4-4.5 µIU/ml', 'name' => 'All Ages'],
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
     * Create repeat visits for EVERY patient so delta analysis shows trends.
     * Each patient gets 3-5 dated visits with clinically consistent value
     * drifts (anaemia, diabetes, lipid disturbance, thyroid drift, recovery)
     * plus stable filler parameters so every panel parameter has a sparkline.
     */
    private function seedDeltaHistory(): void
    {
        $patients = Patient::orderBy('id')->get();
        if ($patients->isEmpty()) {
            return;
        }

        $user = \App\Models\User::first();
        $refService = app(ReferenceRangeService::class);
        $deltaService = app(DeltaAnalysisService::class);
        $labNoService = app(LabNumberService::class);

        $tests = array_filter([
            'CBC'   => Test::where('name', 'Complete Blood Count (CBC)')->first(),
            'FBS'   => Test::where('name', 'Fasting Blood Sugar (FBS)')->first(),
            'LIPID' => Test::where('name', 'Lipid Profile')->first(),
            'TFT'   => Test::where('name', 'Thyroid Function Test (TFT)')->first(),
        ]);
        if (!$tests) {
            return;
        }

        // Per-patient clinical storylines (keyed by the demo patient names).
        // Each value series holds one value per visit, oldest → newest. Any
        // patient without an entry falls back to stable values with a gentle
        // drift so everyone still has a delta trend to show.
        $stories = [
            'Tara Ghatani' => [
                'daysAgo' => [70, 49, 28, 14, 3],
                'series'  => [
                    'HAEMOGLOBIN'                 => [12.9, 12.4, 11.7, 10.9, 10.1],
                    'TOTAL LEUCOCYTE COUNT(TLC)'  => [6800, 8100, 9900, 12700, 15400],
                    'NEUTROPHIL'                  => [57, 63, 69, 75, 80],
                    'LYMPHOCYTE'                  => [32, 28, 24, 19, 15],
                    'GLUCOSE FASTING'             => [94, 98, 101, 106, 109],
                ],
            ],
            'Aruna Tandukar' => [
                'daysAgo' => [60, 45, 30, 15, 2],
                'series'  => [
                    'GLUCOSE FASTING'             => [116, 133, 152, 178, 204],
                    'HAEMOGLOBIN'                 => [12.6, 12.3, 12.0, 11.7, 11.4],
                    'TOTAL LEUCOCYTE COUNT(TLC)'  => [7400, 7600, 7900, 8100, 8300],
                ],
            ],
            'Nisha Magar' => [
                'daysAgo' => [55, 36, 18, 4],
                'series'  => [
                    'TOTAL CHOLESTEROL'           => [196, 214, 231, 248],
                    'TRIGLYCERIDES'               => [128, 152, 176, 198],
                    'HDL CHOLESTEROL'             => [44, 42, 39, 37],
                    'LDL CHOLESTEROL'             => [126, 142, 158, 172],
                    'GLUCOSE FASTING'             => [88, 92, 97, 103],
                ],
            ],
            'Nabina Shrestha' => [
                'daysAgo' => [62, 40, 20, 5],
                'series'  => [
                    'TSH'                         => [2.8, 4.9, 7.6, 11.8],
                    'T3'                          => [122, 112, 104, 94],
                    'T4'                          => [7.9, 7.0, 6.1, 5.3],
                    'GLUCOSE FASTING'             => [98, 106, 115, 126],
                ],
            ],
            'Sewak Raj Karki' => [
                'daysAgo' => [45, 30, 18, 8, 1],
                'series'  => [
                    'GLUCOSE FASTING'             => [168, 149, 128, 108, 94],
                    'HAEMOGLOBIN'                 => [13.8, 14.4, 14.9, 15.3, 15.6],
                    'TOTAL LEUCOCYTE COUNT(TLC)'  => [12100, 10400, 8900, 7700, 7200],
                    'NEUTROPHIL'                  => [78, 72, 66, 60, 56],
                ],
            ],
        ];

        foreach ($patients as $patient) {
            // Idempotent per patient — re-running the seeder never duplicates.
            if (LabOrder::where('patient_id', $patient->id)->where('bill_no', 'like', 'DELTA-%')->exists()) {
                continue;
            }

            $this->createDeltaHistory(
                $patient,
                $user,
                $refService,
                $deltaService,
                $labNoService,
                $tests,
                $stories[$patient->name] ?? null
            );
        }
    }

    /**
     * Seed N dated visits for one patient (oldest → newest) so every finding
     * gets a computed delta against the previous visit's result.
     */
    private function createDeltaHistory(
        Patient $patient,
        ?\App\Models\User $user,
        ReferenceRangeService $refService,
        DeltaAnalysisService $deltaService,
        LabNumberService $labNoService,
        array $tests,
        ?array $story
    ): void {
        $series = $story['series'] ?? [];
        $visits = $story['daysAgo'] ?? [];
        $visitCount = max(count($visits), $series ? max(array_map('count', $series)) : 0, 3);

        $stable = $this->stableBaseValues($patient);
        $ageYears = (int) preg_replace('/\D/', '', $patient->age ?? '0');

        for ($v = 0; $v < $visitCount; $v++) {
            $daysAgo = $visits[$v] ?? ($visitCount - $v) * 7;
            $when = Carbon::now()->subDays($daysAgo);

            // Story values first; stable base + gentle drift fills the rest so
            // every parameter has a small sparkline even when not in the story.
            $values = [];
            foreach ($series as $param => $vals) {
                if (isset($vals[$v])) {
                    $values[$param] = (string) $vals[$v];
                }
            }
            foreach ($stable as $param => $base) {
                if (!isset($values[$param])) {
                    $mid = ($visitCount - 1) / 2;
                    $drift = ($v - $mid) * 0.012;
                    $jitter = (($v * 7) % 5 - 2) * 0.4;
                    $values[$param] = (string) round($base * (1 + $drift) + $jitter, 1);
                }
            }

            $order = LabOrder::create([
                'lab_no'       => $labNoService->next('lab_order'),
                'patient_id'   => $patient->id,
                'bill_no'      => 'DELTA-' . str_pad((string) ($patient->id * 100 + $v + 1), 5, '0', STR_PAD_LEFT),
                'bill_date'    => $when->copy()->setTime(9, 0),
                'referred_by'  => 'Dr. SHARAD PANTHI',
                'patient_type' => 'GEN',
                'patient_from' => 'OP',
            ]);

            foreach ($tests as $test) {
                $sample = Sample::create([
                    'lab_order_id'  => $order->id,
                    'test_id'       => $test->id,
                    'specimen_type' => $test->name === 'Complete Blood Count (CBC)' ? 'EDTA' : 'Serum',
                    'status'        => 'Verified',
                    'collected_by'  => $user?->id,
                    'collected_at'  => $when->copy()->setTime(9, 15),
                ]);

                foreach ($test->parameters as $param) {
                    if ($param->is_header || !isset($values[$param->name])) {
                        continue;
                    }

                    $value = $values[$param->name];
                    $range = $refService->resolveFor($param, $patient->gender, $ageYears);
                    $flag = $refService->flag($value, $range);

                    // Delta vs the previous visit's value for the same parameter
                    $previous = Finding::query()
                        ->whereHas('sample', fn ($q) => $q->whereHas('labOrder', fn ($l) => $l->where('patient_id', $patient->id)))
                        ->where('test_parameter_id', $param->id)
                        ->whereNotNull('result_value')
                        ->orderByDesc('entered_at')
                        ->first();

                    $computed = $deltaService->compute($value, $previous, $test->delta_deviation);

                    Finding::create([
                        'sample_id'            => $sample->id,
                        'test_parameter_id'    => $param->id,
                        'reference_range_id'   => $range?->id,
                        'normal_low'           => $range?->normal_low,
                        'normal_high'          => $range?->normal_high,
                        'critical_low'         => $range?->critical_low,
                        'critical_high'        => $range?->critical_high,
                        'display_range'        => $range?->display_range,
                        'result_value'         => $value,
                        'flag'                 => $flag,
                        'abnormal'             => $refService->isAbnormal($flag),
                        'delta_deviation_value'=> $computed['deviation'],
                        'delta_previous'       => $computed['previous'],
                        'entered_by'           => $user?->id,
                        'entered_at'           => $when->copy()->setTime(10, 0),
                    ]);
                }
            }
        }
    }

    /**
     * Gender-aware normal base values used to fill parameters that aren't part
     * of a patient's storyline (so every parameter still has a gentle trend).
     */
    private function stableBaseValues(Patient $patient): array
    {
        $male = $patient->gender === 'Male';
        return [
            'HAEMOGLOBIN'                 => $male ? 15.2 : 13.0,
            'TOTAL LEUCOCYTE COUNT(TLC)'  => 7200,
            'NEUTROPHIL'                  => 60,
            'LYMPHOCYTE'                  => 30,
            'MONOCYTE'                    => 4,
            'EOSINOPHIL'                  => 3,
            'BASOPHIL'                    => 1,
            'RBC'                         => $male ? 5.1 : 4.5,
            'PCV'                         => $male ? 45 : 40,
            'MCV'                         => 85,
            'GLUCOSE FASTING'             => 92,
            'TOTAL CHOLESTEROL'           => 182,
            'TRIGLYCERIDES'               => 128,
            'HDL CHOLESTEROL'             => 46,
            'LDL CHOLESTEROL'             => 108,
            'VLDL'                        => 26,
            'T3'                          => 118,
            'T4'                          => 7.6,
            'TSH'                         => 2.4,
        ];
    }
}
