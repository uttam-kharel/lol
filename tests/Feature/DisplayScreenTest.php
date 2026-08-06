<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Module;
use App\Models\Patient;
use App\Models\LabOrder;
use App\Models\Sample;
use App\Models\Test;
use App\Models\TestDepartment;
use App\Models\TestGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DisplayScreenTest extends TestCase
{
    use RefreshDatabase;

    private int $labCounter = 200000;

    protected function setUp(): void
    {
        parent::setUp();

        Module::updateOrCreate(['id' => 'investigation'], [
            'name' => 'Investigation',
            'icon' => 'M12 6V4',
            'color' => 'primary',
        ]);

        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $dept = TestDepartment::create(['name' => 'Biochemistry']);
        $group = TestGroup::create(['name' => 'Routine']);
        $this->test = Test::create(['department_id' => $dept->id, 'group_id' => $group->id, 'name' => 'FBS', 'default_price' => 150]);
    }

    private function makeOrder(Patient $patient, array $sampleStatuses): LabOrder
    {
        $order = LabOrder::create([
            'lab_no' => 'L' . (string) $this->labCounter++,
            'patient_id' => $patient->id,
            'bill_no' => 'BL-' . (10000 + $this->labCounter),
            'bill_date' => now(),
            'referred_by' => 'Dr. Self',
            'patient_type' => 'OP',
            'patient_from' => 'OP',
        ]);

        foreach ($sampleStatuses as $status) {
            Sample::create([
                'lab_order_id' => $order->id,
                'test_id' => $this->test->id,
                'specimen_type' => 'Blood',
                'status' => $status,
            ]);
        }

        return $order;
    }

    private function makePatient(string $name): Patient
    {
        return Patient::create([
            'uhid' => 'UHID-' . strtoupper(str_replace(' ', '', $name)),
            'name' => $name,
            'age' => '30Y',
            'gender' => 'F',
            'phone' => '9800000001',
        ]);
    }

    public function test_display_screen_route_renders_queue(): void
    {
        $patient = $this->makePatient('Rita Sharma');
        $this->makeOrder($patient, ['Pending']);

        $this->actingAs(User::first())
            ->get('/modules/investigation/display-screen')
            ->assertOk()
            ->assertSee('Display Screen')
            ->assertSee('Awaiting Collection')
            ->assertSee('Rita Sharma');
    }

    public function test_display_screen_json_endpoint_buckets_orders(): void
    {
        $pendingA = $this->makePatient('Pending One');
        $pendingB = $this->makePatient('Pending Two');
        $processing = $this->makePatient('Processing Patient');
        $done = $this->makePatient('Done Patient');
        $stale = $this->makePatient('Old Patient');

        $this->makeOrder($pendingA, ['Pending', 'Pending']);                // awaiting: 2 orders
        $this->makeOrder($pendingB, ['Pending']);
        $this->makeOrder($processing, ['Collected', 'Finding Entered']);    // processing: 1
        $this->makeOrder($done, ['Verified', 'Dispatched']);                // completed: 1

        // An old order (bill_date outside the 24h window) must not appear.
        $old = $this->makeOrder($stale, ['Pending']);
        $old->update(['bill_date' => now()->subDays(3)]);

        $response = $this->actingAs(User::first())
            ->getJson('/modules/investigation/display-screen/data')
            ->assertOk()
            ->assertJsonStructure(['awaiting', 'processing', 'completed', 'counts', 'updatedAt']);

        $data = $response->json();

        $this->assertCount(2, $data['awaiting']);
        $this->assertCount(1, $data['processing']);
        $this->assertCount(1, $data['completed']);
        $this->assertSame(2, $data['counts']['awaiting']);
        $this->assertSame(1, $data['counts']['processing']);
        $this->assertSame(1, $data['counts']['completed']);

        $names = array_column($data['awaiting'], 'name');
        $this->assertContains('Pending One', $names);
        $this->assertContains('Pending Two', $names);
        $this->assertNotContains('Old Patient', $names);
    }
}
