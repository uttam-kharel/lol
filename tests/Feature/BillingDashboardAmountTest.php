<?php

namespace Tests\Feature;

use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\Sample;
use App\Models\Test;
use App\Models\TestGroup;
use App\Models\TestDepartment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingDashboardAmountTest extends TestCase
{
    use RefreshDatabase;

    public function test_lab_order_amount_is_computed_from_test_prices(): void
    {
        $dept = TestDepartment::create(['name' => 'Biochemistry']);
        $group = TestGroup::create(['name' => 'Basic']);

        $fbs = Test::create(['name' => 'FBS', 'group_id' => $group->id, 'department_id' => $dept->id, 'default_price' => 150.00]);
        $cbc = Test::create(['name' => 'CBC', 'group_id' => $group->id, 'department_id' => $dept->id, 'default_price' => 400.00]);

        $patient = Patient::create([
            'name' => 'Test Patient',
            'uhid' => 'TP-'.random_int(100000, 999999),
            'gender' => 'Male',
            'age' => '30 Years',
            'phone' => '98'.random_int(10000000, 99999999),
        ]);
        $order = LabOrder::create([
            'lab_no' => 'L-TEST-0001',
            'bill_no' => 'BL-TEST-0001',
            'patient_id' => $patient->id,
            'payment_status' => 'Pending',
        ]);

        Sample::create(['lab_order_id' => $order->id, 'test_id' => $fbs->id, 'status' => 'Pending']);
        Sample::create(['lab_order_id' => $order->id, 'test_id' => $cbc->id, 'status' => 'Pending']);

        $this->assertEquals(550.00, $order->amount);

        // paid_amount is null until a payment completes — amount must still be visible
        $this->assertNull($order->paid_amount);
    }
}
