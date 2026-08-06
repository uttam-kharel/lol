<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Module;
use App\Services\LabSetupRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LabSetupPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Module must exist before LabSystemSeeder creates its navigation item.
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

        $this->seed(\Database\Seeders\LabSystemSeeder::class);
        $this->seed(\Database\Seeders\LabSetupSeeder::class);
    }

    public function test_registry_has_all_setup_entities(): void
    {
        $entities = array_keys(LabSetupRegistry::entities());

        $this->assertContains('allergy', $entities);
        $this->assertContains('analyzer', $entities);
        $this->assertContains('reagent', $entities);
        $this->assertContains('specimen', $entities);
        $this->assertContains('sequence-definition', $entities);
        $this->assertContains('unit-of-measure', $entities);
        $this->assertGreaterThanOrEqual(30, count($entities));
    }

    public function test_livewire_component_renders_entity_table(): void
    {
        $this->actingAs(User::first());

        \Livewire\Livewire::test(\App\Livewire\Setup\LabSetupManager::class, ['entity' => 'allergy'])
            ->assertSet('entity', 'allergy')
            ->assertSee('Add Allergy')
            ->assertSee('Penicillin');

        \Livewire\Livewire::test(\App\Livewire\Setup\LabSetupManager::class, ['entity' => 'specimen'])
            ->assertSee('EDTA Blood')
            ->assertSee('Add Specimen');

        \Livewire\Livewire::test(\App\Livewire\Setup\LabSetupManager::class, ['entity' => 'analyzer'])
            ->assertSee('Sysmex XN-1000');
    }

    public function test_create_and_toggle_active(): void
    {
        $this->actingAs(User::first());

        \Livewire\Livewire::test(\App\Livewire\Setup\LabSetupManager::class, ['entity' => 'specimen'])
            ->call('openCreate')
            ->set('form.name', 'Synovial Fluid')
            ->call('save')
            ->assertSet('showModal', false)
            ->assertSee('Synovial Fluid');

        $specimenId = (new \App\Models\LabSetupItem())->setTable('specimens')->newQuery()->where('name', 'Synovial Fluid')->value('id');

        \Livewire\Livewire::test(\App\Livewire\Setup\LabSetupManager::class, ['entity' => 'specimen'])
            ->assertSee('Synovial Fluid')
            ->call('toggleActive', $specimenId);

        $this->assertDatabaseHas('specimens', ['id' => $specimenId, 'active' => 0]);
    }

    public function test_module_route_renders_lab_setup_page(): void
    {
        $this->actingAs(User::first());

        $this->get('/modules/investigation/lab-setup/allergy')
            ->assertOk()
            ->assertSee('Allergy');
    }

    public function test_test_setup_page_renders_uniform_table(): void
    {
        $this->actingAs(User::first());

        $this->get('/modules/investigation/test-setup')
            ->assertOk()
            ->assertSee('Test Setup')
            ->assertSee('table-pin-rows')
            ->assertSee('S.N.')
            ->assertSee('Add Department');

        // The ranges tab renders its own parameter-gated panel, not a stray
        // header add-button opening the wrong modal.
        \Livewire\Livewire::test(\App\Livewire\Setup\TestSetup::class)
            ->call('switchTab', 'ranges')
            ->assertOk()
            ->assertSee('Reference Ranges')
            ->assertSee('Choose a test parameter');
    }
}
