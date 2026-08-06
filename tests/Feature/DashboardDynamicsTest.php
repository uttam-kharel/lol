<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Module;
use App\Models\Patient;
use App\Models\LabOrder;
use App\Models\Sample;
use App\Models\Test;

class DashboardDynamicsTest extends TestCase
{
    use RefreshDatabase;

    private function seedBasics(): void
    {
        User::create(['name' => 'Admin', 'username' => 'admin', 'email' => 'admin@test.com', 'password' => bcrypt('x')]);
        Module::updateOrCreate(['id' => 'investigation'], [
            'name' => 'Investigation',
            'icon' => 'M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18',
            'color' => 'primary',
            'order_index' => 10,
        ]);
        Module::updateOrCreate(['id' => 'billing'], ['name' => 'Billing', 'icon' => 'M9', 'color' => 'success', 'order_index' => 20]);
        Module::updateOrCreate(['id' => 'patient-administration'], ['name' => 'Patient Admin', 'icon' => 'M9', 'color' => 'accent', 'order_index' => 30]);
        Module::updateOrCreate(['id' => 'user-management'], ['name' => 'User Management', 'icon' => 'M9', 'color' => 'secondary', 'order_index' => 40]);
        Module::updateOrCreate(['id' => 'opd'], ['name' => 'OPD', 'icon' => 'M9', 'color' => 'info', 'order_index' => 50]);
        Module::updateOrCreate(['id' => 'reports'], ['name' => 'Reports', 'icon' => 'M9', 'color' => 'warning', 'order_index' => 60]);
    }

    public function test_investigation_dashboard_renders_with_period_data()
    {
        $this->seedBasics();
        $admin = User::first();

        $this->actingAs($admin)
            ->get('/modules/investigation?period=month')
            ->assertOk()
            ->assertSee('Test Performed')
            ->assertSee('Bill Performed')
            ->assertSee('Analyzer Status');
    }

    public function test_investigation_dashboard_uses_real_counts()
    {
        $this->seedBasics();
        $admin = User::first();

        Test::create(['name' => 'CBC', 'department_id' => null]);
        $patient = Patient::create(['name' => 'Ram', 'uhid' => 'U1', 'age' => '30', 'gender' => 'M']);
        $order = LabOrder::create([
            'lab_no' => 'L1001',
            'bill_no' => 'BL-1001',
            'patient_id' => $patient->id,
            'bill_date' => now(),
            'patient_from' => 'OP',
            'payment_status' => 'Paid',
            'paid_amount' => 500,
        ]);
        Sample::create(['lab_order_id' => $order->id, 'test_id' => 1, 'status' => 'Collected', 'collected_at' => now()]);

        $this->actingAs($admin)
            ->get('/modules/investigation?period=all')
            ->assertOk()
            ->assertSee('Analyzer Status')
            ->assertSee('In Progress');
    }

    public function test_patient_admin_csv_export_returns_csv()
    {
        $this->seedBasics();
        $admin = User::first();

        Patient::create(['name' => 'Sita', 'uhid' => 'U1', 'age' => '25', 'gender' => 'F']);
        Patient::create(['name' => 'Gopal', 'uhid' => 'U2', 'age' => '40', 'gender' => 'M']);

        $response = $this->actingAs($admin)
            ->get('/modules/patient-administration/export?filter=month');

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('Sita', $response->streamedContent());
        $this->assertStringContainsString('Gopal', $response->streamedContent());
    }

    public function test_user_management_dashboard_has_working_roles_card()
    {
        $this->seedBasics();
        $admin = User::first();

        $this->actingAs($admin)
            ->get('/modules/user-management')
            ->assertOk()
            ->assertSee('Roles', false)
            ->assertSee('role-setup');
    }
}
