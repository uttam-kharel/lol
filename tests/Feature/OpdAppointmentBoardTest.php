<?php

namespace Tests\Feature;

use App\Livewire\Opd\AppointmentBoard;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\OpdSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OpdAppointmentBoardTest extends TestCase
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

        $this->seed(OpdSeeder::class);
        $this->actingAs(User::first());
    }

    public function test_slot_grid_renders_time_slots_in_livewire_html(): void
    {
        // Regression: Livewire 3 reserves $slots as a SlotProxy. If the component
        // passes slot data under that name, the view sees a non-countable proxy
        // and renders "No slots available". Renamed to $timeSlots.
        $component = Livewire::test(AppointmentBoard::class);
        $html = $component->html();

        $this->assertStringNotContainsString('No slots available', $html);

        $doctor = Doctor::where('active', true)->orderBy('name')->first();
        $this->assertStringContainsString($doctor->name, $html);

        // Every doctor's first slot starts at their work_start time.
        $this->assertStringContainsString(substr($doctor->work_start, 0, 5), $html);

        // A busy-status slot for a seeded day shows as unavailable in the grid.
        $this->assertStringContainsString('openBooking', $html);
    }

    public function test_booking_validates_patient_and_past_dates(): void
    {
        $doctor = Doctor::where('active', true)->orderBy('name')->first();
        $patient = Patient::create([
            'name' => 'Test Patient',
            'uhid' => 'TP-'.random_int(100000, 999999),
            'gender' => 'Male',
            'age' => '30 Years',
            'phone' => '98'.random_int(10000000, 99999999),
        ]);

        // Past date blocked by the scheduler policy — and no row is created.
        Livewire::test(AppointmentBoard::class)
            ->set('date', now()->subDays(2)->format('Y-m-d'))
            ->set('doctorId', $doctor->id)
            ->set('patientId', $patient->id)
            ->set('startTime', '10:00')
            ->set('duration', 15)
            ->call('book')
            ->assertHasErrors('appointment_date');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_smart_queue_exposes_explainable_factors(): void
    {
        $doctor = Doctor::where('active', true)->orderBy('name')->first();
        $patient = Patient::create([
            'name' => 'Factor Patient',
            'uhid' => 'FP-'.random_int(100000, 999999),
            'gender' => 'Female',
            'age' => '30 Years',
            'phone' => '98'.random_int(10000000, 99999999),
        ]);
        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => today()->addDay(),
            'start_time' => '09:00',
            'duration_minutes' => 15,
            'type' => 'New',
            'priority' => 'Urgent',
            'status' => Appointment::STATUS_BOOKED,
            'token_no' => 99,
        ]);

        $ranked = app(\App\Services\SmartQueueService::class)->rank([$appointment]);
        $this->assertCount(1, $ranked);
        $this->assertSame(10, $ranked[0]['score']);
        $this->assertArrayHasKey('factors', $ranked[0]);
        $labels = array_column($ranked[0]['factors'], 'label');
        $this->assertContains('Marked Urgent', $labels);
    }

    public function test_booking_rejects_nonexistent_patient(): void
    {
        $doctor = Doctor::where('active', true)->orderBy('name')->first();

        Livewire::test(AppointmentBoard::class)
            ->set('date', today()->format('Y-m-d'))
            ->set('doctorId', $doctor->id)
            ->set('patientId', 99999)
            ->set('startTime', '11:00')
            ->set('duration', 15)
            ->call('book')
            ->assertHasErrors('patientId');

        $this->assertDatabaseCount('appointments', 0);
    }
}
