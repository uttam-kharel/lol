<?php

namespace Tests\Feature;

use App\Livewire\Investigation\DeltaAnalysis;
use App\Models\Finding;
use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\Sample;
use App\Models\Test;
use App\Models\TestGroup;
use App\Models\TestDepartment;
use App\Models\TestParameter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DeltaAnalysisUrlPersistenceTest extends TestCase
{
    use RefreshDatabase;

    private function makePatientWithFinding(): Patient
    {
        $dept = TestDepartment::create(['name' => 'Biochemistry']);
        $group = TestGroup::create(['name' => 'Basic']);
        $test = Test::create([
            'name' => 'FBS', 'group_id' => $group->id,
            'department_id' => $dept->id, 'default_price' => 150.00,
        ]);
        $param = TestParameter::create([
            'test_id' => $test->id, 'name' => 'Fasting Glucose',
            'unit' => 'mg/dL', 'is_header' => false,
        ]);

        $patient = Patient::create([
            'name' => 'Delta Test Patient',
            'uhid' => 'DP-'.random_int(100000, 999999),
            'gender' => 'Male',
            'age' => '30 Years',
            'phone' => '98'.random_int(10000000, 99999999),
        ]);
        $order = LabOrder::create([
            'lab_no' => 'L-DELTA-0001',
            'bill_no' => 'BL-DELTA-0001',
            'patient_id' => $patient->id,
            'payment_status' => 'Pending',
        ]);
        $sample = Sample::create(['lab_order_id' => $order->id, 'test_id' => $test->id, 'status' => 'Finding Entered']);
        Finding::create([
            'sample_id' => $sample->id,
            'test_parameter_id' => $param->id,
            'result_value' => '95',
            'flag' => 'Normal',
            'entered_at' => now(),
        ]);

        return $patient;
    }

    public function test_selected_patient_is_restored_from_url_query_string(): void
    {
        $patient = $this->makePatientWithFinding();

        // Simulate a full page reload with ?patient=<id> in the URL
        $component = Livewire::withQueryParams(['patient' => $patient->id])->test(DeltaAnalysis::class);

        $component->assertSet('selectedPatientId', $patient->id)
            ->assertSee('Delta Test Patient')
            ->assertSee('Back to All Patients'); // detail view, not the list
    }

    public function test_invalid_patient_id_from_url_falls_back_to_list(): void
    {
        $component = Livewire::withQueryParams(['patient' => 99999999])->test(DeltaAnalysis::class);

        $component->assertSet('selectedPatientId', null)
            ->assertSee('All Patients')
            ->assertDontSee('Back to All Patients');
    }

    public function test_select_patient_shows_detail_and_reset_returns_to_list(): void
    {
        $patient = $this->makePatientWithFinding();
        $component = Livewire::withQueryParams([])->test(DeltaAnalysis::class);

        $component->call('selectPatient', $patient->id)
            ->assertSet('selectedPatientId', $patient->id)
            ->assertSee('Back to All Patients')
            ->call('resetPatient')
            ->assertSet('selectedPatientId', null)
            ->assertSee('All Patients');
    }
}
