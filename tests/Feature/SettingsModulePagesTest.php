<?php

namespace Tests\Feature;

use App\Models\NavigationItem;
use App\Models\User;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsModulePagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->seed(SettingsSeeder::class);
        $this->actingAs(User::first());
    }

    public function test_settings_module_is_registered_with_navigation(): void
    {
        $this->assertDatabaseHas('modules', ['id' => 'settings']);

        $this->assertGreaterThanOrEqual(5, NavigationItem::where('module_id', 'settings')->count());
        $this->assertDatabaseHas('navigation_items', [
            'module_id' => 'settings',
            'href' => '/modules/settings/test-setup',
        ]);
    }

    public function test_settings_dashboard_renders(): void
    {
        $this->get('/modules/settings')
            ->assertOk()
            ->assertSee('System Status')
            ->assertSee('Module Setup')
            ->assertSee('Reference Ranges');
    }

    public function test_all_settings_setup_submodules_render(): void
    {
        foreach (['module-setup', 'user-setup', 'test-setup', 'role-setup'] as $submodule) {
            $this->get("/modules/settings/{$submodule}")->assertOk();
        }
    }
}
