<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\TestDepartment;
use App\Models\TestGroup;
use App\Models\Test;
use App\Models\Patient;
use App\Models\LabOrder;
use App\Models\Sample;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Add Departments
        $bio = TestDepartment::create(['name' => 'Biochemistry']);
        $hema = TestDepartment::create(['name' => 'Hematology']);
        $micro = TestDepartment::create(['name' => 'Microbiology']);

        // Add Groups
        $routine = TestGroup::create(['name' => 'Routine']);
        $special = TestGroup::create(['name' => 'Special']);

        // Add Tests
        $tests = [
            ['department_id' => $hema->id, 'group_id' => $routine->id, 'name' => 'Complete Blood Count (CBC)', 'default_price' => 500, 'method' => 'Automated'],
            ['department_id' => $bio->id, 'group_id' => $routine->id, 'name' => 'Fasting Blood Sugar (FBS)', 'default_price' => 150, 'method' => 'Hexokinase'],
            ['department_id' => $bio->id, 'group_id' => $routine->id, 'name' => 'Lipid Profile', 'default_price' => 800, 'method' => 'Enzymatic'],
            ['department_id' => $micro->id, 'group_id' => $routine->id, 'name' => 'Urine Routine Examination', 'default_price' => 150, 'method' => 'Microscopy'],
            ['department_id' => $bio->id, 'group_id' => $special->id, 'name' => 'Thyroid Function Test (TFT)', 'default_price' => 1200, 'method' => 'CLIA'],
        ];

        $testModels = [];
        $parameterModels = [];
        foreach ($tests as $testData) {
            // Idempotent: LabSystemSeeder/TestCatalogSeeder may have already
            // created these tests (tests.name is unique).
            $test = Test::updateOrCreate(['name' => $testData['name']], $testData);
            $testModels[] = $test;
            
            // Add a default parameter for each test (unique per test+name)
            $parameterModels[$test->id] = \App\Models\TestParameter::firstOrCreate([
                'test_id' => $test->id,
                'name' => $test->name . ' Result',
            ], [
                'unit' => 'N/A',
                'reference_range' => 'Normal'
            ]);
        }

        // Add Patients
        $patientsData = [
            ['uhid' => '82004351', 'name' => 'Tara Ghatani', 'age' => '36Y', 'gender' => 'F', 'phone' => '9800000001', 'address' => 'Kathmandu'],
            ['uhid' => '82004350', 'name' => 'Aruna Tandukar', 'age' => '48Y', 'gender' => 'F', 'phone' => '9800000002', 'address' => 'Kathmandu'],
            ['uhid' => '82004349', 'name' => 'Nisha Magar', 'age' => '30Y', 'gender' => 'F', 'phone' => '9800000003', 'address' => 'Bhaktapur'],
            ['uhid' => '82004348', 'name' => 'Nabina Shrestha', 'age' => '35Y', 'gender' => 'F', 'phone' => '9800000004', 'address' => 'Lalitpur'],
            ['uhid' => '82004347', 'name' => 'Sewak Raj Karki', 'age' => '21Y', 'gender' => 'M', 'phone' => '9800000005', 'address' => 'Kathmandu'],
        ];

        $patientModels = [];
        foreach ($patientsData as $pData) {
            $patientModels[] = Patient::create($pData);
        }

        // Add Lab Orders
        // We simulate patients being in different states
        $statuses = [
            ['status' => 'Pending', 'is_collected' => false, 'has_findings' => false],
            ['status' => 'Collected', 'is_collected' => true, 'has_findings' => false],
            ['status' => 'Collected', 'is_collected' => true, 'has_findings' => true], // For Findings Entered
        ];

        $labNoCounter = 26000001;
        $billNoCounter = 10001;

        foreach ($patientModels as $i => $patient) {
            $labOrder = LabOrder::create([
                'lab_no' => 'L' . $labNoCounter++,
                'patient_id' => $patient->id,
                'bill_no' => 'BL-' . $billNoCounter++,
                'bill_date' => Carbon::now()->subDays(rand(0, 5)),
                'referred_by' => 'Dr. Self',
                'patient_type' => 'OP',
                'patient_from' => 'OP',
                'created_at' => Carbon::now()->subHours(rand(1, 48)),
            ]);

            $statusData = $statuses[$i % 3];
            $tCount = rand(1, 3);
            $randomTests = collect($testModels)->random($tCount);

            foreach ($randomTests as $test) {
                $sample = Sample::create([
                    'lab_order_id' => $labOrder->id,
                    'test_id' => $test->id,
                    'specimen_type' => 'Blood',
                    'status' => $statusData['status'],
                    'collected_at' => $statusData['is_collected'] ? Carbon::now()->subHours(rand(1, 10)) : null,
                ]);

                if ($statusData['has_findings']) {
                    \App\Models\Finding::create([
                        'sample_id' => $sample->id,
                        'test_parameter_id' => $parameterModels[$test->id]->id,
                        'entered_by' => 1, // assuming superadmin
                        'result_value' => '12.5',
                        'flag' => 'Normal',
                        'entered_at' => Carbon::now()->subHours(rand(1, 5)),
                    ]);
                }
            }
        }
    }
}
