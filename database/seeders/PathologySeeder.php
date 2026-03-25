<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TestDepartment;
use App\Models\TestGroup;
use App\Models\Test;
use App\Models\TestParameter;
use App\Models\Patient;
use App\Models\LabOrder;
use App\Models\Sample;
use App\Models\Finding;
use App\Models\User;

class PathologySeeder extends Seeder
{
    public function run()
    {
        // 1. Departments
        $deptPatho = TestDepartment::create(['name' => 'HAEMATOLOGY']);
        $deptBio   = TestDepartment::create(['name' => 'BIOCHEMISTRY']);
        $deptSero  = TestDepartment::create(['name' => 'SEROLOGY']);

        // 2. Groups
        $grpCBC = TestGroup::create(['name' => 'COMPLETE BLOOD COUNT']);
        $grpRFT = TestGroup::create(['name' => 'RENAL FUNCTION TEST']);
        $grpMisc = TestGroup::create(['name' => 'MISCELLANEOUS']);

        // 3. Tests
        $testCBC = Test::create([
            'department_id' => $deptPatho->id,
            'group_id' => $grpCBC->id,
            'name' => 'COMPLETE BLOOD COUNT (CBC)',
            'method' => 'Automated Analyzer',
            'default_price' => 450
        ]);

        $testFasting = Test::create([
            'department_id' => $deptBio->id,
            'group_id' => $grpRFT->id,
            'name' => 'GLUCOSE FASTING',
            'method' => 'Colorimetric',
            'unit' => 'mg/dl',
            'default_price' => 150
        ]);

        $testRA = Test::create([
            'department_id' => $deptSero->id,
            'group_id' => $grpMisc->id,
            'name' => 'RA FACTOR QUANTITATIVE',
            'method' => 'Nephelometry Immunoassay',
            'unit' => 'IU/ml',
            'default_price' => 600
        ]);

        // 4. Parameters
        $cbcParams = [
            ['name' => 'HAEMOGLOBIN', 'unit' => 'gm/dl', 'ref' => '13-18', 'hdr' => false],
            ['name' => 'TOTAL LEUCOCYTE COUNT(TLC)', 'unit' => '/cumm', 'ref' => '4000-11000', 'hdr' => false],
            ['name' => 'DIFFERENTIAL LEUKOCYTES COUNT (DLC)', 'unit' => null, 'ref' => null, 'hdr' => true],
            ['name' => 'NEUTROPHIL', 'unit' => '%', 'ref' => '45-75', 'hdr' => false],
            ['name' => 'LYMPHOCYTE', 'unit' => '%', 'ref' => '20-45', 'hdr' => false],
            ['name' => 'MONOCYTE', 'unit' => '%', 'ref' => '2-8', 'hdr' => false],
            ['name' => 'EOSINOPHIL', 'unit' => '%', 'ref' => '1-6', 'hdr' => false],
            ['name' => 'BASOPHIL', 'unit' => '%', 'ref' => '0-2', 'hdr' => false],
            ['name' => 'RBC', 'unit' => 'mill/cumm', 'ref' => '3.8-5.9', 'hdr' => false],
            ['name' => 'PCV', 'unit' => '%', 'ref' => '36-54', 'hdr' => false],
            ['name' => 'MCV', 'unit' => 'fl', 'ref' => '76-96', 'hdr' => false],
        ];

        foreach ($cbcParams as $i => $p) {
            TestParameter::create([
                'test_id' => $testCBC->id,
                'name' => $p['name'],
                'unit' => $p['unit'],
                'reference_range' => $p['ref'],
                'is_header' => $p['hdr'],
                'order_index' => $i
            ]);
        }

        TestParameter::create([
            'test_id' => $testFasting->id,
            'name' => 'GLUCOSE FASTING',
            'unit' => 'mg/dl',
            'reference_range' => '70-110',
            'order_index' => 1
        ]);

        TestParameter::create([
            'test_id' => $testRA->id,
            'name' => 'RA FACTOR QUANTITATIVE',
            'unit' => 'IU/ml',
            'reference_range' => '< 14.0',
            'order_index' => 1
        ]);

        // 5. Patients
        $user = User::first(); // Assuming admin is super admin

        $p1 = Patient::create([
            'uhid' => '82004001',
            'name' => 'BISHNU SHRESTHA',
            'age' => '48Y',
            'gender' => 'M',
            'phone' => '9841234567',
            'address' => 'Kathmandu'
        ]);

        $p2 = Patient::create([
            'uhid' => '82004002',
            'name' => 'SURESH YADAV',
            'age' => '35Y',
            'gender' => 'M',
            'phone' => '9812345678',
            'address' => 'Lalitpur'
        ]);

        // 6. Lab Orders
        $order1 = LabOrder::create([
            'lab_no' => 'L26000001',
            'patient_id' => $p1->id,
            'bill_no' => 'CS82/83-0003097',
            'bill_date' => now()->subHours(5),
            'referred_by' => 'Dr. SHARAD PANTHI',
            'patient_type' => 'GEN',
            'patient_from' => 'OP',
        ]);

        $order2 = LabOrder::create([
            'lab_no' => 'L26000002',
            'patient_id' => $p2->id,
            'bill_no' => 'CS82/83-0003098',
            'bill_date' => now()->subHours(2),
            'referred_by' => 'Dr. KAMAL SHARMA',
            'patient_type' => 'GEN',
            'patient_from' => 'IP',
        ]);

        // 7. Samples
        $s1 = Sample::create([
            'lab_order_id' => $order1->id,
            'test_id' => $testCBC->id,
            'specimen_type' => 'EDTA',
            'status' => 'Collected',
            'collected_by' => $user->id,
            'collected_at' => now()->subHours(4)
        ]);

        $s2 = Sample::create([
            'lab_order_id' => $order2->id,
            'test_id' => $testFasting->id,
            'specimen_type' => 'Serum',
            'status' => 'Pending',
        ]);
        
        $s3 = Sample::create([
            'lab_order_id' => $order1->id,
            'test_id' => $testRA->id,
            'specimen_type' => 'Serum',
            'status' => 'Collected',
            'collected_by' => $user->id,
            'collected_at' => now()->subHours(4)
        ]);

        // 8. Findings for S1 (CBC)
        $findingsCBC = [
            'HAEMOGLOBIN' => '13.5',
            'TOTAL LEUCOCYTE COUNT(TLC)' => '7500',
            'NEUTROPHIL' => '60',
            'LYMPHOCYTE' => '32',
            'MONOCYTE' => '5',
            'EOSINOPHIL' => '2',
            'BASOPHIL' => '1',
            'RBC' => '4.5',
            'PCV' => '42',
            'MCV' => '85',
        ];

        foreach ($testCBC->parameters as $param) {
            if (!$param->is_header && isset($findingsCBC[$param->name])) {
                Finding::create([
                    'sample_id' => $s1->id,
                    'test_parameter_id' => $param->id,
                    'result_value' => $findingsCBC[$param->name],
                    'flag' => 'Normal',
                    'entered_by' => $user->id,
                    'entered_at' => now()->subHours(3)
                ]);
            }
        }
        
        // Finding for S3 (RA Factor)
        foreach ($testRA->parameters as $param) {
            Finding::create([
                'sample_id' => $s3->id,
                'test_parameter_id' => $param->id,
                'result_value' => '18.5',
                'flag' => 'High',
                'entered_by' => $user->id,
                'entered_at' => now()->subHours(2)
            ]);
        }
    }
}
