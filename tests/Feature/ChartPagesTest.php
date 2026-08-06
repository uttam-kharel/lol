<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Module;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ChartPagesTest extends TestCase
{
    use RefreshDatabase;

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

        $this->seed(\Database\Seeders\LabSystemSeeder::class);
        $this->seed(\Database\Seeders\DemoDataSeeder::class);
    }

    public function test_analytics_page_renders(): void
    {
        $this->actingAs(User::first());

        // Was a hard 500 from two stacked bugs: a PHP 8.4 Collection mutation
        // in PopulationAnalyticsService::volumeTrend and a broken Blade
        // @json([...]) inline array in the analytics-dashboard view.
        $this->get('/modules/investigation/analytics')
            ->assertOk();
    }

    public function test_delta_analysis_page_renders(): void
    {
        $this->actingAs(User::first());

        $this->get('/modules/investigation/delta-analysis')
            ->assertOk()
            ->assertSee('Delta Analysis');
    }

    public function test_delta_analysis_patient_view_builds_delta_history(): void
    {
        $this->actingAs(User::first());

        $patient = \App\Models\Patient::whereHas('labOrders.samples.findings', function ($q) {
            $q->whereNotNull('result_value')->where('result_value', '!=', '');
        })->firstOrFail();

        \Livewire\Livewire::test(\App\Livewire\Investigation\DeltaAnalysis::class)
            ->call('selectPatient', $patient->id)
            ->assertSet('selectedPatientId', $patient->id)
            ->assertSee('Delta Deviation by Parameter')
            ->assertSee('Back to All Patients');
    }

    public function test_volume_trend_service_returns_per_day_rows(): void
    {
        $trend = app(\App\Services\PopulationAnalyticsService::class)->volumeTrend(7);

        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $trend);
        $this->assertCount(7, $trend);
        $this->assertArrayHasKey('samples', $trend->first());
        $this->assertArrayHasKey('findings', $trend->first());
    }
}
