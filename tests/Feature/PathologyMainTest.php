<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use App\Models\LabOrder;
use App\Models\Sample;
use App\Models\Test;
use App\Models\TestDepartment;
use App\Models\TestGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

class PathologyMainTest extends TestCase
{
    use RefreshDatabase;

    private int $labCounter = 100000;

    protected function setUp(): void
    {
        parent::setUp();

        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $hema = TestDepartment::create(['name' => 'Hematology']);
        $bio = TestDepartment::create(['name' => 'Biochemistry']);
        $group = TestGroup::create(['name' => 'Routine']);

        $this->cbc = Test::create(['department_id' => $hema->id, 'group_id' => $group->id, 'name' => 'CBC', 'default_price' => 500]);
        $this->fbs = Test::create(['department_id' => $bio->id, 'group_id' => $group->id, 'name' => 'FBS', 'default_price' => 150]);

        $this->patient = Patient::create([
            'uhid' => 'UHID-TEST-1',
            'name' => 'Test Patient',
            'age' => '30Y',
            'gender' => 'M',
            'phone' => '9800000001',
            'scheme' => 'GOVT',
        ]);
    }

    private function makeOrder(string $referredBy = 'Dr. Self', ?Test $test = null, ?Patient $patient = null): LabOrder
    {
        $p = $patient ?? $this->patient;
        $order = LabOrder::create([
            'lab_no' => 'L' . (string) $this->labCounter++,
            'patient_id' => $p->id,
            'bill_no' => 'BL-' . (10000 + $this->labCounter),
            'bill_date' => now(),
            'referred_by' => $referredBy,
            'patient_type' => 'OP',
            'patient_from' => 'OP',
        ]);
        Sample::create([
            'lab_order_id' => $order->id,
            'test_id' => ($test ?? $this->cbc)->id,
            'specimen_type' => 'Blood',
            'status' => 'Pending',
        ]);
        return $order;
    }

    public function test_pagination_splits_results_and_goto_page_works(): void
    {
        for ($i = 0; $i < 25; $i++) {
            $this->makeOrder();
        }

        $component = Livewire::test(\App\Livewire\Investigation\PathologyMain::class)
            ->assertSet('perPage', 15);

        // Page 1 holds 15 of the 25 filtered orders
        $this->assertSame(25, $component->instance()->patients->total());
        $this->assertSame(15, $component->instance()->patients->count());
        $this->assertSame(1, $component->instance()->patients->currentPage());

        // Move to page 2 -> the remaining 10
        $component->call('gotoPage', 2)
            ->assertSet('paginators.page', 2);

        $this->assertSame(25, $component->instance()->patients->total());
        $this->assertSame(10, $component->instance()->patients->count());
        $this->assertSame(2, $component->instance()->patients->currentPage());
    }

    public function test_per_page_change_resets_to_first_page(): void
    {
        for ($i = 0; $i < 40; $i++) {
            $this->makeOrder();
        }

        Livewire::test(\App\Livewire\Investigation\PathologyMain::class)
            ->call('gotoPage', 2)
            ->assertSet('paginators.page', 2)
            ->set('perPage', 30)
            ->assertSet('paginators.page', 1);

        $this->assertSame(40, Livewire::test(\App\Livewire\Investigation\PathologyMain::class)
            ->set('perPage', 30)
            ->instance()->patients->total());
    }

    public function test_department_filter_limits_orders(): void
    {
        $hema = $this->cbc->department;
        for ($i = 0; $i < 5; $i++) {
            $this->makeOrder(test: $this->cbc); // Hematology
        }
        for ($i = 0; $i < 3; $i++) {
            $this->makeOrder(test: $this->fbs); // Biochemistry
        }

        $component = Livewire::test(\App\Livewire\Investigation\PathologyMain::class)
            ->set('department', (string) $hema->id);

        $this->assertSame(5, $component->instance()->patients->total());
        $component->assertSee('CBC');
    }

    public function test_test_name_filter_limits_orders(): void
    {
        for ($i = 0; $i < 4; $i++) {
            $this->makeOrder(test: $this->fbs);
        }
        for ($i = 0; $i < 6; $i++) {
            $this->makeOrder(test: $this->cbc);
        }

        $component = Livewire::test(\App\Livewire\Investigation\PathologyMain::class)
            ->set('testName', (string) $this->fbs->id);

        $this->assertSame(4, $component->instance()->patients->total());
        $component->assertSee('FBS');
    }

    public function test_scheme_filter_limits_orders(): void
    {
        $insured = Patient::create([
            'uhid' => 'UHID-TEST-2',
            'name' => 'Insured Patient',
            'age' => '40Y',
            'gender' => 'F',
            'phone' => '9800000002',
            'scheme' => 'INS',
        ]);

        $this->makeOrder();                          // GOVT patient
        $this->makeOrder(patient: $insured);         // INS patient

        $component = Livewire::test(\App\Livewire\Investigation\PathologyMain::class)
            ->set('scheme', 'INS');

        $this->assertSame(1, $component->instance()->patients->total());
        $component->assertSee('Insured Patient')->assertDontSee('Test Patient');
    }

    public function test_referred_by_filter_limits_orders(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->makeOrder('Dr. Sharma');
        }
        $this->makeOrder('Dr. KC');

        $component = Livewire::test(\App\Livewire\Investigation\PathologyMain::class)
            ->set('referredBy', 'Dr. KC');

        $this->assertSame(1, $component->instance()->patients->total());
        $component->assertSee('Dr. KC');
    }

    public function test_counts_reflect_active_filters(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->makeOrder(test: $this->cbc);
        }
        for ($i = 0; $i < 7; $i++) {
            $this->makeOrder(test: $this->fbs);
        }

        $component = Livewire::test(\App\Livewire\Investigation\PathologyMain::class);
        $this->assertSame(12, $component->instance()->counts['All']);

        $component->set('department', (string) $this->cbc->department->id);
        $this->assertSame(5, $component->instance()->counts['All']);
    }
}
