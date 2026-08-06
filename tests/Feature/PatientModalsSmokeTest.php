<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Livewire\Livewire;
use App\Livewire\Investigation\PatientModals;
use App\Models\LabOrder;

class PatientModalsSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_lab_modal_renders_with_search_and_tabs()
    {
        \App\Models\User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        // Module must exist before the investigation menu/nav seeder runs.
        \App\Models\Module::updateOrCreate(['id' => 'investigation'], [
            'name' => 'Investigation',
            'icon' => 'M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18',
            'color' => 'primary',
            'order_index' => 10,
        ]);

        $this->seed(\Database\Seeders\LabSystemSeeder::class);
        $this->seed(\Database\Seeders\DemoDataSeeder::class);

        $order = LabOrder::with(['samples'])->first();
        $this->assertNotNull($order, 'no seeded lab order');

        Livewire::test(PatientModals::class)
            ->call('openLabModal', $order->lab_no, 'sample-collection')
            ->assertSet('searchTest', '')
            ->assertSet('activeLabTab', 'sample-collection')
            ->assertSee('Search for Test')
            ->assertSee('Sample Collection')
            ->call('openLabModal', $order->lab_no, 'findings-entry')
            ->assertSet('activeLabTab', 'findings-entry');
    }

    public function test_search_filters_pending_groups()
    {
        \App\Models\User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        \App\Models\Module::updateOrCreate(['id' => 'investigation'], [
            'name' => 'Investigation',
            'icon' => 'M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18',
            'color' => 'primary',
            'order_index' => 10,
        ]);

        $this->seed(\Database\Seeders\LabSystemSeeder::class);
        $this->seed(\Database\Seeders\DemoDataSeeder::class);

        $order = LabOrder::with(['samples'])->first();
        $this->assertNotNull($order);

        $component = Livewire::test(PatientModals::class)
            ->call('openLabModal', $order->lab_no, 'sample-collection');

        // A nonsense query should leave no pending/complete rows rendered.
        $component->set('searchTest', 'zzzz-nothing-matches')
            ->assertSee('No sample collection data found.');
    }
}
