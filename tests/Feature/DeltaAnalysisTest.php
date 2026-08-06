<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Livewire\Investigation\DeltaAnalysis;
use App\Models\Finding;
use App\Models\LabOrder;
use App\Models\Module;
use App\Models\Patient;
use App\Models\Sample;
use App\Models\Test;
use App\Models\TestDepartment;
use App\Models\TestParameter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

class DeltaAnalysisTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Module::updateOrCreate(['id' => 'investigation'], [
            'name' => 'Investigation',
            'icon' => 'M12 6V4',
            'color' => 'warning',
        ]);

        $this->user = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
    }

    /** Seed a patient with two dated findings on one parameter (a delta history). */
    private function seedPatientWithHistory(): Patient
    {
        $dept = TestDepartment::create(['name' => 'Biochemistry']);
        $test = Test::create(['name' => 'Glucose', 'department_id' => $dept->id, 'default_price' => 150]);
        $param = TestParameter::create(['test_id' => $test->id, 'name' => 'FBS', 'is_header' => false, 'unit' => 'mg/dL']);

        $patient = Patient::create([
            'uhid' => 'UH-200',
            'name' => 'Delta Patient',
            'gender' => 'Female',
            'age' => '40 Years',
            'phone' => '9800000002',
        ]);

        foreach (['L2001', 'L2002'] as $i => $labNo) {
            $order = LabOrder::create([
                'patient_id' => $patient->id,
                'lab_no' => $labNo,
                'bill_no' => 'BL-20' . $i,
                'bill_date' => now()->subDays(2 - $i),
            ]);
            $sample = Sample::create([
                'lab_order_id' => $order->id,
                'test_id' => $test->id,
                'status' => 'Verified',
            ]);
            Finding::create([
                'sample_id' => $sample->id,
                'test_parameter_id' => $param->id,
                'result_value' => $i === 0 ? '95' : '120',
                'flag' => $i === 0 ? 'Normal' : 'High',
                'abnormal' => $i === 1,
                'entered_at' => now()->subDays(2 - $i)->addHours(3),
                'entered_by' => $this->user->id,
            ]);
        }

        return $patient;
    }

    public function test_delta_analysis_shows_all_patients_table(): void
    {
        $this->seedPatientWithHistory();

        Livewire::test(DeltaAnalysis::class)
            ->assertSee('Delta Patient')
            ->assertSee('See Delta');
    }

    public function test_delta_analysis_renders_pie_bar_line_charts_for_selected_patient(): void
    {
        $patient = $this->seedPatientWithHistory();

        Livewire::test(DeltaAnalysis::class)
            ->set('selectedPatientId', $patient->id)
            ->assertSee('Back to All Patients')
            ->assertSee('Result Trends')
            ->assertSee('Flag Distribution')
            ->assertSee('Delta Deviation by Parameter')
            ->assertSee('deltaTrendChart')
            ->assertSee('deltaFlagChart')
            ->assertSee('deltaDeviationChart')
            ->assertSee('delta-chart-data');
    }

    public function test_delta_analysis_resets_to_all_patients(): void
    {
        $patient = $this->seedPatientWithHistory();

        Livewire::test(DeltaAnalysis::class)
            ->set('selectedPatientId', $patient->id)
            ->call('resetPatient')
            ->assertSee('See Delta')
            ->assertDontSee('Result Trends');
    }
}
