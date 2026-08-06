<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Module;
use App\Models\Patient;
use App\Models\LabOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BillingReportsModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['billing', 'reports'] as $id) {
            Module::updateOrCreate(['id' => $id], [
                'name' => ucfirst($id),
                'icon' => 'M12 6V4',
                'color' => 'primary',
            ]);
        }

        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $patient = Patient::create([
            'uhid' => '82004351',
            'name' => 'Tara Ghatani',
            'age' => '34',
            'gender' => 'F',
        ]);

        LabOrder::create([
            'lab_no' => 'L26000001',
            'patient_id' => $patient->id,
            'bill_no' => 'BL-10001',
            'bill_date' => now(),
            'referred_by' => 'Dr. Test',
            'patient_type' => 'GEN',
            'patient_from' => 'OP',
            'payment_method' => 'Cash',
            'payment_status' => 'Paid',
            'paid_amount' => 550.00,
        ]);
    }

    public function test_billing_module_page_renders(): void
    {
        $this->actingAs(User::first());

        $this->get('/modules/billing')
            ->assertOk()
            ->assertSee('Billing')
            ->assertSee('L26000001')
            ->assertSee('Tara Ghatani')
            ->assertSee('Print');
    }

    public function test_billing_module_search_filters_orders(): void
    {
        $this->actingAs(User::first());

        $this->get('/modules/billing?q=L26000001')
            ->assertOk()
            ->assertSee('L26000001');

        $this->get('/modules/billing?q=nomatch')
            ->assertOk()
            ->assertSee('No bills found');
    }

    public function test_reports_module_page_renders_directory(): void
    {
        $this->actingAs(User::first());

        $this->get('/modules/reports')
            ->assertOk()
            ->assertSee('Reports Directory')
            ->assertSee('Delta Analysis')
            ->assertSee('Findings Entered')
            ->assertSee('Agent Wise Test')
            ->assertSee('Turn Around Time');
    }
}
