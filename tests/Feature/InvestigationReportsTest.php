<?php

namespace Tests\Feature;

use Tests\TestCase;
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

class InvestigationReportsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Module::updateOrCreate(['id' => 'investigation'], [
            'name' => 'Investigation',
            'icon' => 'M12 6V4',
            'color' => 'primary',
        ]);

        $this->user = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
    }

    /** Seed one department, test, parameter, patient, order, sample and finding. */
    private function seedLabData(): void
    {
        $dept = TestDepartment::create(['name' => 'Biochemistry']);
        $test = Test::create(['name' => 'Glucose', 'department_id' => $dept->id, 'default_price' => 150]);
        $param = TestParameter::create(['test_id' => $test->id, 'name' => 'FBS', 'is_header' => false, 'unit' => 'mg/dL']);

        $patient = Patient::create([
            'uhid' => 'UH-100',
            'name' => 'Report Patient',
            'gender' => 'Male',
            'age' => '35 Years',
            'phone' => '9800000001',
        ]);

        $order = LabOrder::create([
            'patient_id' => $patient->id,
            'lab_no' => 'L1000',
            'bill_no' => 'BL-1000',
            'bill_date' => now()->subDay(),
        ]);

        $sample = Sample::create([
            'lab_order_id' => $order->id,
            'test_id' => $test->id,
            'status' => 'Verified',
            'collected_at' => now()->subDay()->addHours(1),
        ]);

        Finding::create([
            'sample_id' => $sample->id,
            'test_parameter_id' => $param->id,
            'result_value' => '95',
            'flag' => 'Normal',
            'abnormal' => false,
            'entered_at' => now()->subDay()->addHours(3),
            'entered_by' => null,
        ]);
    }

    public function test_all_report_pages_render_ok(): void
    {
        $this->seedLabData();

        $reports = [
            'agent-wise-test',
            'analyzer-quality-control',
            'analyzer-result',
            'department-wise-collection',
            'hranalysis',
            'microbiology-culture',
            'test-done-on',
            'outsource-sample',
            'patient-test-details',
            'test-reference',
            'tat',
            'workflow-status',
            'worklist',
        ];

        foreach ($reports as $slug) {
            $response = $this->actingAs($this->user)
                ->get('/modules/investigation/report/' . $slug);

            $response->assertOk();
            $response->assertSee('Report');
        }
    }

    public function test_patient_test_details_shows_all_patients_and_selection(): void
    {
        $this->seedLabData();
        $patient = Patient::where('name', 'Report Patient')->first();

        // No search needed — the full registry renders as a table.
        $this->actingAs($this->user)
            ->get('/modules/investigation/report/patient-test-details')
            ->assertOk()
            ->assertSee('Report Patient')
            ->assertSee('View Details');

        // Search narrows the list.
        $this->actingAs($this->user)
            ->get('/modules/investigation/report/patient-test-details?q=Report')
            ->assertOk()
            ->assertSee('Report Patient');

        // Selecting the patient shows their orders and findings.
        $this->actingAs($this->user)
            ->get('/modules/investigation/report/patient-test-details?patient=' . $patient->id)
            ->assertOk()
            ->assertSee('Report Patient')
            ->assertSee('L1000')
            ->assertSee('FBS');
    }

    public function test_unknown_report_returns_404(): void
    {
        $this->actingAs($this->user)
            ->get('/modules/investigation/report/not-a-real-report')
            ->assertNotFound();
    }

    public function test_test_done_on_accepts_days_filter(): void
    {
        $this->seedLabData();

        $this->actingAs($this->user)
            ->get('/modules/investigation/report/test-done-on?days=7')
            ->assertOk()
            ->assertSee('Last 7 days');
    }

    public function test_findings_entered_report_lists_orders_with_entered_findings(): void
    {
        $this->seedLabData();

        // The seeded sample is status 'Verified' → the row shows the Verified stage,
        // while the filter pill label also contains 'Finding Entered'.
        $this->actingAs($this->user)
            ->get('/modules/investigation/report/findings-entered')
            ->assertOk()
            ->assertSee('Report Patient')
            ->assertSee('L1000')
            ->assertSee('Verified')
            ->assertSee('View PDF');
    }

    public function test_findings_entered_report_search_by_lab_no(): void
    {
        $this->seedLabData();

        $this->actingAs($this->user)
            ->get('/modules/investigation/report/findings-entered?q=L1000')
            ->assertOk()
            ->assertSee('L1000');
    }

    public function test_findings_entered_report_stage_filter(): void
    {
        $this->seedLabData();

        // Seeded sample is Verified — filtering by Finding Entered should show the
        // empty state (no orders in that stage), while Verified shows the order.
        $this->actingAs($this->user)
            ->get('/modules/investigation/report/findings-entered?status=Finding+Entered')
            ->assertOk()
            ->assertSee('No reports ready');

        $this->actingAs($this->user)
            ->get('/modules/investigation/report/findings-entered?status=Verified')
            ->assertOk()
            ->assertSee('L1000');
    }

    public function test_report_pdf_route_streams_pdf(): void
    {
        $this->seedLabData();

        $order = \App\Models\LabOrder::where('lab_no', 'L1000')->first();

        $response = $this->actingAs($this->user)
            ->get('/modules/investigation/report/' . $order->id . '/pdf');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        // Dompdf output starts with the PDF magic bytes.
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }
}
