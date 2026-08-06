<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TestDepartment;
use App\Models\TestGroup;
use App\Models\Test;
use App\Models\TestParameter;
use App\Models\ReferenceRange;

/**
 * Seeds a realistic lab test catalog with PRICES and reference ranges.
 *
 * This is the same spirit as the TestsSeeder / UomSeeder / ReferenceRangesSeeder
 * from the classic LIS project (/home/thesicnkess/Desktop/lab), adapted to this
 * app's schema: Test → TestParameter (panel members) → ReferenceRange.
 *
 * Idempotent — updateOrCreate keyed on test name, so re-running is safe.
 */
class TestCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // ── Departments & groups ───────────────────────────────────────────
        $departments = [
            'Hematology' => 400,
            'Biochemistry' => 350,
            'Serology' => 300,
            'Microbiology' => 350,
            'Immunology' => 450,
            'Urinalysis' => 250,
            'Coagulation' => 300,
            'Endocrinology' => 500,
        ];

        $deptMap = [];
        foreach ($departments as $name => $_) {
            $deptMap[$name] = TestDepartment::firstOrCreate(['name' => $name]);
        }

        $routine = TestGroup::firstOrCreate(['name' => 'Routine']);
        $panel = TestGroup::firstOrCreate(['name' => 'Panel']);
        $special = TestGroup::firstOrCreate(['name' => 'Special']);

        // ── Tests (name, dept, group, unit, method, price) ─────────────────
        $tests = [
            // Hematology
            ['Complete Blood Count (CBC)', 'Hematology', 'panel', 'See parameters', 'Automated Haematology Analyzer', 400, [
                ['HAEMOGLOBIN', 'gm/dl', [['Both', 0, 150, 13.5, 17.5, '13.5-17.5 gm/dl', 6.0, 22.0]]],
                ['TOTAL LEUCOCYTE COUNT(TLC)', '/cumm', [['Both', 0, 150, 4000, 11000, '4000-11000 /cumm', 1000, 30000]]],
                ['NEUTROPHIL', '%', [['Both', 0, 150, 45, 75, '45-75 %', 10, 95]]],
                ['LYMPHOCYTE', '%', [['Both', 0, 150, 20, 45, '20-45 %', 5, 90]]],
                ['MONOCYTE', '%', [['Both', 0, 150, 2, 8, '2-8 %']]],
                ['EOSINOPHIL', '%', [['Both', 0, 150, 1, 6, '1-6 %']]],
                ['BASOPHIL', '%', [['Both', 0, 150, 0, 2, '0-2 %']]],
                ['RBC', 'mill/cumm', [['Male', 18, 150, 4.5, 5.9, '4.5-5.9 mill/cumm'], ['Female', 18, 150, 3.8, 5.2, '3.8-5.2 mill/cumm']]],
                ['PCV', '%', [['Both', 0, 150, 36, 54, '36-54 %']]],
                ['MCV', 'fl', [['Both', 0, 150, 76, 96, '76-96 fl']]],
                ['MCH', 'pg', [['Both', 0, 150, 27, 32, '27-32 pg']]],
                ['MCHC', 'g/dl', [['Both', 0, 150, 32, 36, '32-36 g/dl']]],
                ['PLATELET COUNT', '/cumm', [['Both', 0, 150, 150000, 450000, '150000-450000 /cumm', 20000, 900000]]],
            ]],
            ['Erythrocyte Sedimentation Rate (ESR)', 'Hematology', 'routine', 'mm/hr', 'Westergren Method', 150, [
                ['ESR 1ST HOUR', 'mm/hr', [['Male', 0, 150, 0, 15, '0-15 mm/hr'], ['Female', 0, 150, 0, 20, '0-20 mm/hr']]],
            ]],
            ['Bleeding Time (BT)', 'Coagulation', 'routine', 'min', 'Duke Method', 120, [
                ['BLEEDING TIME', 'min', [['Both', 0, 150, 1, 4, '1-4 min']]],
            ]],
            ['Clotting Time (CT)', 'Coagulation', 'routine', 'min', 'Lee-White Method', 120, [
                ['CLOTTING TIME', 'min', [['Both', 0, 150, 5, 10, '5-10 min']]],
            ]],

            // Biochemistry
            ['Fasting Blood Sugar (FBS)', 'Biochemistry', 'panel', 'mg/dl', 'GOD-POD End Point', 150, [
                ['GLUCOSE FASTING', 'mg/dl', [['Both', 0, 150, 70, 110, '70-110 mg/dl', 40, 400]]],
            ]],
            ['Post Prandial Blood Sugar (PPBS)', 'Biochemistry', 'routine', 'mg/dl', 'GOD-POD End Point', 150, [
                ['GLUCOSE PP', 'mg/dl', [['Both', 0, 150, 80, 140, '80-140 mg/dl', 40, 450]]],
            ]],
            ['HbA1c (Glycated Hemoglobin)', 'Biochemistry', 'special', '%', 'HPLC', 600, [
                ['HbA1c', '%', [['Both', 0, 150, 4, 5.6, '4.0-5.6 %', 4, 15]]],
            ]],
            ['Lipid Profile', 'Biochemistry', 'panel', 'See parameters', 'Enzymatic Colorimetric', 550, [
                ['TOTAL CHOLESTEROL', 'mg/dl', [['Both', 0, 150, 150, 200, '150-200 mg/dl', 80, 400]]],
                ['TRIGLYCERIDE', 'mg/dl', [['Both', 0, 150, 50, 150, '50-150 mg/dl', 30, 600]]],
                ['HDL CHOLESTEROL', 'mg/dl', [['Male', 0, 150, 40, 60, '40-60 mg/dl'], ['Female', 0, 150, 45, 65, '45-65 mg/dl']]],
                ['LDL CHOLESTEROL', 'mg/dl', [['Both', 0, 150, 70, 130, '70-130 mg/dl']]],
                ['VLDL', 'mg/dl', [['Both', 0, 150, 10, 30, '10-30 mg/dl']]],
                ['CHOL/HDL RATIO', 'ratio', [['Both', 0, 150, 3, 5, '3.0-5.0']]],
            ]],
            ['Renal Function Test (RFT)', 'Biochemistry', 'panel', 'See parameters', 'Kinetic Jaffe / Urease', 450, [
                ['UREA', 'mg/dl', [['Both', 0, 150, 15, 45, '15-45 mg/dl', 100, 300]]],
                ['CREATININE', 'mg/dl', [['Male', 0, 150, 0.7, 1.3, '0.7-1.3 mg/dl'], ['Female', 0, 150, 0.5, 1.1, '0.5-1.1 mg/dl']]],
                ['URIC ACID', 'mg/dl', [['Male', 0, 150, 3.5, 7.2, '3.5-7.2 mg/dl'], ['Female', 0, 150, 2.6, 6.0, '2.6-6.0 mg/dl']]],
            ]],
            ['Liver Function Test (LFT)', 'Biochemistry', 'panel', 'See parameters', 'IFCC / Kinetic', 600, [
                ['TOTAL BILIRUBIN', 'mg/dl', [['Both', 0, 150, 0.2, 1.2, '0.2-1.2 mg/dl', 5, 30]]],
                ['DIRECT BILIRUBIN', 'mg/dl', [['Both', 0, 150, 0, 0.3, '0.0-0.3 mg/dl']]],
                ['SGPT (ALT)', 'U/L', [['Both', 0, 150, 7, 56, '7-56 U/L', 200, 3000]]],
                ['SGOT (AST)', 'U/L', [['Both', 0, 150, 10, 40, '10-40 U/L', 200, 3000]]],
                ['ALKALINE PHOSPHATASE', 'U/L', [['Both', 0, 150, 40, 130, '40-130 U/L']]],
                ['TOTAL PROTEIN', 'g/dl', [['Both', 0, 150, 6.4, 8.3, '6.4-8.3 g/dl']]],
                ['ALBUMIN', 'g/dl', [['Both', 0, 150, 3.5, 5.2, '3.5-5.2 g/dl']]],
            ]],

            // Serology / Microbiology
            ['Widal Test', 'Serology', 'routine', 'titre', 'Slide Agglutination', 300, [
                ['S.TYPHI O', 'titre', [['Both', 0, 150, 0, 80, '<1:80']]],
                ['S.TYPHI H', 'titre', [['Both', 0, 150, 0, 80, '<1:80']]],
            ]],
            ['Dengue NS1 Antigen', 'Serology', 'routine', '—', 'Rapid Immunochromatographic', 500, [
                ['DENGUE NS1', '—', [['Both', 0, 150, 0, 1, 'Negative']]],
            ]],
            ['Malaria (Peripheral Smear)', 'Microbiology', 'routine', '—', 'Microscopy', 250, [
                ['MALARIA PARASITE', '—', [['Both', 0, 150, 0, 1, 'Negative']]],
            ]],

            // Urinalysis
            ['Urine Routine Examination (URE)', 'Urinalysis', 'routine', 'See parameters', 'Manual + Strip', 200, [
                ['APPEARANCE', '—', [['Both', 0, 150, 0, 1, 'Clear']]],
                ['ALBUMIN', '—', [['Both', 0, 150, 0, 1, 'Nil']]],
                ['SUGAR', '—', [['Both', 0, 150, 0, 1, 'Nil']]],
                ['MICROSCOPIC EXAM', '—', [['Both', 0, 150, 0, 10, 'Nil']]],
            ]],

            // Endocrinology
            ['Thyroid Profile (T3, T4, TSH)', 'Endocrinology', 'panel', 'See parameters', 'CLIA', 900, [
                ['T3', 'ng/dl', [['Both', 0, 150, 80, 200, '80-200 ng/dl']]],
                ['T4', 'ug/dl', [['Both', 0, 150, 4.5, 12.5, '4.5-12.5 ug/dl']]],
                ['TSH', 'mIU/L', [['Both', 0, 150, 0.4, 4.5, '0.4-4.5 mIU/L', 0.1, 50]]],
            ]],
        ];

        foreach ($tests as [$name, $dept, $groupKey, $unit, $method, $price, $params]) {
            $group = $groupKey === 'panel' ? $panel : ($groupKey === 'special' ? $special : $routine);

            $test = Test::updateOrCreate(
                ['name' => $name],
                [
                    'department_id' => $deptMap[$dept]->id,
                    'group_id' => $group->id,
                    'unit' => $unit,
                    'method' => $method,
                    'default_price' => $price,
                    'result_type' => 'numeric',
                    'decimal_precision' => 1,
                    'show_flag' => true,
                    'delta_deviation' => 15,
                ]
            );

            // Parameters (idempotent per test)
            $orderIndex = 1;
            foreach ($params as [$paramName, $paramUnit, $ranges]) {
                $param = TestParameter::firstOrCreate(
                    ['test_id' => $test->id, 'name' => $paramName],
                    ['unit' => $paramUnit, 'order_index' => $orderIndex++, 'is_header' => false]
                );

                foreach ($ranges as $range) {
                    [$gender, $ageFrom, $ageTo, $low, $high, $display] = array_pad($range, 6, null);
                    $critLow = $range[6] ?? null;
                    $critHigh = $range[7] ?? null;

                    ReferenceRange::firstOrCreate(
                        [
                            'test_parameter_id' => $param->id,
                            'gender' => $gender,
                            'age_from' => $ageFrom,
                            'age_to' => $ageTo,
                        ],
                        [
                            'name' => $paramName,
                            'age_from_type' => 'Years',
                            'age_to_type' => 'Years',
                            'normal_low' => $low,
                            'normal_high' => $high,
                            'critical_low' => $critLow,
                            'critical_high' => $critHigh,
                            'display_range' => $display,
                            'active' => true,
                        ]
                    );
                }
            }
        }
    }
}
