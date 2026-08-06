<?php

namespace Tests\Feature;

use App\Livewire\PatientAdmin\PatientManager;
use App\Models\Finding;
use App\Models\LabOrder;
use App\Models\Module;
use App\Models\Patient;
use App\Models\Sample;
use App\Models\Test;
use App\Services\PortalSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class PortalSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.lab_report.base_url' => 'http://portal.test']);
        config(['services.lab_report.api_token' => 'test-token']);

        // LabSystemSeeder inserts a navigation item for this module (FK constraint).
        Module::updateOrCreate(['id' => 'investigation'], [
            'name' => 'Investigation',
            'icon' => 'M12 6V4',
            'color' => 'primary',
        ]);
    }

    private function makePatient(): Patient
    {
        return Patient::create([
            'uhid' => 'UHID26080001',
            'name' => 'Test Patient',
            'age' => '30Y',
            'gender' => 'M',
            'phone' => '9841234567',
        ]);
    }

    public function test_ensure_portal_account_generates_username_from_phone(): void
    {
        $patient = $this->makePatient();

        $service = app(PortalSyncService::class);
        $generated = $service->ensurePortalAccount($patient);

        $this->assertTrue($generated['created']);
        $this->assertSame('9841234567', $generated['username']);
        $this->assertNotEmpty($generated['password']);
        $this->assertSame('9841234567', $patient->fresh()->portal_username);
        $this->assertTrue(password_verify($generated['password'], $patient->fresh()->portal_password));
    }

    public function test_sync_patient_posts_account_to_portal(): void
    {
        Http::fake([
            'http://portal.test/api/patient' => Http::response(['status' => 'success'], 200),
        ]);

        $patient = $this->makePatient();
        $service = app(PortalSyncService::class);
        $generated = $service->ensurePortalAccount($patient);
        $result = $service->syncPatient($patient, $generated['password']);

        $this->assertTrue($result['success']);
        $this->assertNotNull($patient->fresh()->portal_synced_at);

        Http::assertSent(function ($request) {
            return $request->url() === 'http://portal.test/api/patient'
                && $request->hasHeader('token', 'test-token')
                && $request['user_name'] === '9841234567'
                && $request['password'] !== '';
        });
    }

    public function test_sync_patient_reports_failure_without_throwing(): void
    {
        Http::fake([
            'http://portal.test/api/patient' => Http::response(['status' => 'failure'], 500),
        ]);

        $patient = $this->makePatient();
        $service = app(PortalSyncService::class);
        $generated = $service->ensurePortalAccount($patient);
        $result = $service->syncPatient($patient, $generated['password']);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('HTTP 500', $result['message']);
    }

    public function test_render_pdf_generates_valid_pdf(): void
    {
        $this->seed(\Database\Seeders\LabSystemSeeder::class);

        $patient = $this->makePatient();
        $order = LabOrder::create([
            'lab_no' => 'L00000001',
            'patient_id' => $patient->id,
            'bill_no' => 'BL-10001',
            'bill_date' => now(),
            'referred_by' => 'Dr. Self',
            'patient_type' => 'OP',
        ]);

        $cbc = Test::where('name', 'Complete Blood Count (CBC)')->firstOrFail();
        $sample = Sample::create([
            'lab_order_id' => $order->id,
            'test_id' => $cbc->id,
            'specimen_type' => 'EDTA',
            'status' => 'Verified',
        ]);

        $param = $cbc->parameters()->first();
        Finding::create([
            'sample_id' => $sample->id,
            'test_parameter_id' => $param->id,
            'result_value' => '14.5',
            'display_range' => $param->reference_range,
        ]);

        $pdf = app(PortalSyncService::class)->renderPdf($order);

        $this->assertStringStartsWith('%PDF', $pdf);
    }

    public function test_push_verified_report_posts_pdf_to_portal(): void
    {
        Http::fake([
            'http://portal.test/api/report' => Http::response(['status' => 'success'], 200),
        ]);

        $this->seed(\Database\Seeders\LabSystemSeeder::class);

        $patient = $this->makePatient();
        $service = app(PortalSyncService::class);
        $service->ensurePortalAccount($patient);

        $order = LabOrder::create([
            'lab_no' => 'L00000002',
            'patient_id' => $patient->id,
            'bill_no' => 'BL-10002',
            'bill_date' => now(),
            'referred_by' => 'Dr. Self',
            'patient_type' => 'OP',
        ]);

        $cbc = Test::where('name', 'Complete Blood Count (CBC)')->firstOrFail();
        $sample = Sample::create([
            'lab_order_id' => $order->id,
            'test_id' => $cbc->id,
            'specimen_type' => 'EDTA',
            'status' => 'Verified',
        ]);
        $param = $cbc->parameters()->first();
        Finding::create([
            'sample_id' => $sample->id,
            'test_parameter_id' => $param->id,
            'result_value' => '14.5',
            'display_range' => $param->reference_range,
        ]);

        $result = $service->pushVerifiedReport($order);

        $this->assertTrue($result['success']);
        $this->assertNotNull($order->fresh()->portal_pushed_at);

        Http::assertSent(function ($request) {
            if ($request->url() !== 'http://portal.test/api/report') {
                return false;
            }
            $decoded = base64_decode($request['report'], true);

            return $request->hasHeader('token', 'test-token')
                && $request['hospital_no'] === '1'
                && $request['lab_no'] === 'L00000002'
                && $request['user_name'] === '9841234567'
                && $decoded !== false
                && str_starts_with($decoded, '%PDF');
        });
    }

    public function test_push_regenerates_password_when_account_never_synced(): void
    {
        // Registration-time sync failed (portal_synced_at null) but a verified
        // report is later pushed — the password must be regenerated + re-synced so
        // the portal account never ends up with the default '123456' fallback.
        Http::fake([
            'http://portal.test/api/patient' => Http::response(['status' => 'success'], 200),
            'http://portal.test/api/report' => Http::response(['status' => 'success'], 200),
        ]);

        $this->seed(\Database\Seeders\LabSystemSeeder::class);

        $patient = $this->makePatient();
        $patient->update([
            'portal_username' => '9841234567',
            'portal_password' => bcrypt('oldpass123'),
            'portal_synced_at' => null, // sync never succeeded
        ]);

        $order = LabOrder::create([
            'lab_no' => 'L00000003',
            'patient_id' => $patient->id,
            'bill_no' => 'BL-10003',
            'bill_date' => now(),
            'referred_by' => 'Dr. Self',
            'patient_type' => 'OP',
        ]);
        $cbc = Test::where('name', 'Complete Blood Count (CBC)')->firstOrFail();
        $sample = Sample::create([
            'lab_order_id' => $order->id,
            'test_id' => $cbc->id,
            'specimen_type' => 'EDTA',
            'status' => 'Verified',
        ]);
        $param = $cbc->parameters()->first();
        Finding::create([
            'sample_id' => $sample->id,
            'test_parameter_id' => $param->id,
            'result_value' => '14.5',
            'display_range' => $param->reference_range,
        ]);

        $result = app(PortalSyncService::class)->pushVerifiedReport($order);

        $this->assertTrue($result['success']);
        $fresh = $patient->fresh();
        $this->assertNotNull($fresh->portal_synced_at);
        $this->assertFalse(password_verify('oldpass123', $fresh->portal_password)); // password was regenerated

        // The report push must carry the regenerated plaintext password.
        Http::assertSent(function ($request) {
            return $request->url() === 'http://portal.test/api/report'
                && isset($request['password']) && $request['password'] !== ''
                && $request['password'] !== null;
        });
    }

    public function test_fetch_report_gets_pdf_and_metadata_from_portal(): void
    {
        Http::fake([
            'http://portal.test/api/report/*' => Http::response([
                'status' => 'success',
                'lab_no' => 'L00000002',
                'hospital_no' => '1',
                'name' => 'Test Patient',
                'bill_no' => 'BL-10002',
                'bill_date' => '2026-08-06',
                'published_at' => '2026-08-06 09:53:46',
                'pdf_base64' => base64_encode('%PDF-1.4-fake'),
                'public_url' => '/report/1/L00000002',
            ], 200),
        ]);

        $result = app(PortalSyncService::class)->fetchReport('L00000002', '1');

        $this->assertTrue($result['success']);
        $this->assertSame('L00000002', $result['report']['lab_no']);
        $this->assertSame('Test Patient', $result['report']['name']);
        $this->assertSame(base64_encode('%PDF-1.4-fake'), $result['report']['pdf_base64']);
        $this->assertSame('http://portal.test/report/1/L00000002', $result['report']['public_url']);

        Http::assertSent(function ($request) {
            return $request->url() === 'http://portal.test/api/report/L00000002?hospital_no=1'
                && $request->hasHeader('token', 'test-token');
        });
    }

    public function test_fetch_report_404_reports_not_published(): void
    {
        Http::fake([
            'http://portal.test/api/report/*' => Http::response([
                'status' => 'failure',
                'message' => 'Report not found for lab_no: L00000999',
            ], 404),
        ]);

        $result = app(PortalSyncService::class)->fetchReport('L00000999');

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('not published on the portal yet', $result['message']);
    }

    public function test_open_portal_report_modal_fetches_and_shows_pdf(): void
    {
        Http::fake([
            'http://portal.test/api/report/*' => Http::response([
                'status' => 'success',
                'lab_no' => 'L00000002',
                'hospital_no' => '1',
                'name' => 'Test Patient',
                'bill_no' => 'BL-10002',
                'pdf_base64' => base64_encode('%PDF-1.4-fake'),
                'public_url' => '/report/1/L00000002',
            ], 200),
        ]);

        Livewire::test(\App\Livewire\Investigation\PatientModals::class)
            ->set('labNo', 'L00000002')
            ->call('openPortalReport')
            ->assertSet('showPortalReportModal', true)
            ->assertSet('portalReport.lab_no', 'L00000002')
            ->assertSet('portalReport.name', 'Test Patient')
            ->assertSet('portalReport.pdf_base64', null) // base64 handed to JS, not kept in state
            ->assertDispatched('portal-report-pdf')
            ->call('closePortalReport')
            ->assertSet('showPortalReportModal', false);
    }

    public function test_open_portal_report_modal_handles_missing_report(): void
    {
        Http::fake([
            'http://portal.test/api/report/L00000999' => Http::response([
                'status' => 'failure',
                'message' => 'Report not found for lab_no: L00000999',
            ], 404),
        ]);

        Livewire::test(\App\Livewire\Investigation\PatientModals::class)
            ->set('labNo', 'L00000999')
            ->call('openPortalReport')
            ->assertSet('showPortalReportModal', false)
            ->assertSet('portalReport', []);
    }

    public function test_patient_registration_generates_and_shows_credentials(): void
    {
        Http::fake([
            'http://portal.test/api/patient' => Http::response(['status' => 'success'], 200),
        ]);

        Livewire::test(PatientManager::class)
            ->set('firstName', 'John')
            ->set('lastName', 'Doe')
            ->set('age', '30')
            ->set('gender', 'M')
            ->call('save')
            ->assertSet('showPortalCredentials', true)
            ->assertSet('portalSyncSuccess', true);

        $patient = Patient::first();
        $this->assertNotNull($patient);
        $this->assertNotEmpty($patient->portal_username);
        $this->assertNotEmpty($patient->portal_password);
    }
}
