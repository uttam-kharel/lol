<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Finding;
use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\Sample;
use App\Models\Test;
use App\Models\TestParameter;
use App\Services\AppointmentSchedulerService;
use App\Services\ClinicalInsightsService;
use App\Services\FollowUpService;
use App\Services\PaymentService;
use App\Services\QrCodeService;
use App\Services\SearchService;
use App\Services\SmartQueueService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OpdModuleTest extends TestCase
{
    use RefreshDatabase;

    // -----------------------------------------------------------------------
    // Fixtures
    // -----------------------------------------------------------------------

    private function doctor(): Doctor
    {
        return Doctor::create([
            'name' => 'Dr. Test',
            'specialization' => 'General Physician',
            'department' => 'General Medicine',
            'consultation_fee' => 500,
            'slot_minutes' => 15,
            'work_start' => '09:00',
            'work_end' => '17:00',
            'work_days' => [1, 2, 3, 4, 5],
            'active' => true,
        ]);
    }

    private function patient(): Patient
    {
        return Patient::create([
            'uhid' => 'UHID' . rand(1000, 9999),
            'name' => 'Test Patient',
            'age' => '30 Years',
            'gender' => 'M',
            'phone' => '9841000000',
        ]);
    }

    private function book(Doctor $doctor, Patient $patient, string $date, string $time, string $type = 'New', string $priority = 'Normal'): Appointment
    {
        return Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => $date,
            'start_time' => $time,
            'duration_minutes' => 15,
            'type' => $type,
            'priority' => $priority,
            'status' => Appointment::STATUS_BOOKED,
            'token_no' => 1,
            'created_by' => null,
        ]);
    }

    // -----------------------------------------------------------------------
    // Scheduler validations
    // -----------------------------------------------------------------------

    public function test_past_date_booking_is_rejected()
    {
        $doctor = $this->doctor();
        $scheduler = app(AppointmentSchedulerService::class);

        $this->expectException(ValidationException::class);
        $scheduler->validateBooking($doctor, today()->subDay()->format('Y-m-d'), '10:00');
    }

    public function test_same_day_past_time_booking_is_rejected()
    {
        $doctor = $this->doctor();
        $scheduler = app(AppointmentSchedulerService::class);

        $this->expectException(ValidationException::class);
        $scheduler->validateBooking($doctor, today()->format('Y-m-d'), now()->subHour()->format('H:i'));
    }

    public function test_booking_outside_working_hours_is_rejected()
    {
        $doctor = $this->doctor();
        $scheduler = app(AppointmentSchedulerService::class);

        $this->expectException(ValidationException::class);
        $scheduler->validateBooking($doctor, today()->addDay()->format('Y-m-d'), '20:00');
    }

    public function test_doctor_not_working_that_day_is_rejected()
    {
        $doctor = $this->doctor(); // works Mon-Fri
        $scheduler = app(AppointmentSchedulerService::class);

        // Find the next Saturday
        $nextSunday = today()->addDay();
        while ($nextSunday->dayOfWeekIso !== 7) {
            $nextSunday->addDay();
        }

        $this->expectException(ValidationException::class);
        $scheduler->validateBooking($doctor, $nextSunday->format('Y-m-d'), '10:00');
    }

    public function test_double_booking_same_doctor_is_rejected()
    {
        $doctor = $this->doctor();
        $patient = $this->patient();
        $scheduler = app(AppointmentSchedulerService::class);

        $date = today()->addDay()->format('Y-m-d');
        $this->book($doctor, $patient, $date, '10:00');

        $this->expectException(ValidationException::class);
        $scheduler->validateBooking($doctor, $date, '10:00');
    }

    public function test_free_slot_validation_passes()
    {
        $doctor = $this->doctor();
        $scheduler = app(AppointmentSchedulerService::class);

        $scheduler->validateBooking($doctor, today()->addDay()->format('Y-m-d'), '10:00');
        $this->assertTrue(true); // no exception thrown
    }

    public function test_next_available_slot_finds_free_slot()
    {
        $doctor = $this->doctor();
        $patient = $this->patient();
        $scheduler = app(AppointmentSchedulerService::class);

        $date = today()->addDay()->format('Y-m-d');
        $this->book($doctor, $patient, $date, '09:00');

        $next = $scheduler->nextAvailableSlot($doctor, $date, 15);
        $this->assertNotNull($next);
        $this->assertSame('09:15', $next['start']);
    }

    public function test_token_is_incremental_per_doctor_day()
    {
        $doctor = $this->doctor();
        $patient = $this->patient();
        $scheduler = app(AppointmentSchedulerService::class);
        $date = today()->addDay()->format('Y-m-d');

        $this->assertSame(1, $scheduler->nextToken($doctor, $date));

        $appt = $this->book($doctor, $patient, $date, '10:00');
        $appt->update(['token_no' => 1]);

        $this->assertSame(2, $scheduler->nextToken($doctor, $date));
    }

    // -----------------------------------------------------------------------
    // Booking + follow-up workflow
    // -----------------------------------------------------------------------

    public function test_completing_appointment_creates_follow_up()
    {
        $doctor = $this->doctor();
        $patient = $this->patient();
        $appt = $this->book($doctor, $patient, today()->addDay()->format('Y-m-d'), '10:00');

        $appt->update(['status' => Appointment::STATUS_COMPLETED]);

        $service = app(FollowUpService::class);
        $followUp = $service->createFromAppointment($appt->fresh());

        $this->assertInstanceOf(FollowUp::class, $followUp);
        $this->assertSame(FollowUp::STATUS_PENDING, $followUp->status);
        $this->assertSame($patient->id, $followUp->patient_id);
        $this->assertGreaterThanOrEqual(today(), $followUp->due_date);
    }

    public function test_follow_up_can_be_completed()
    {
        $doctor = $this->doctor();
        $patient = $this->patient();
        $appt = $this->book($doctor, $patient, today()->addDay()->format('Y-m-d'), '10:00');

        $followUp = app(FollowUpService::class)->createFromAppointment($appt);
        $completed = app(FollowUpService::class)->complete($followUp);

        $this->assertSame(FollowUp::STATUS_COMPLETED, $completed->status);
        $this->assertNotNull($completed->completed_at);
    }

    public function test_follow_up_risk_drives_due_date()
    {
        $doctor = $this->doctor();
        $patient = $this->patient();
        $service = app(FollowUpService::class);

        $routine = $service->recommendDueDate($patient);
        $this->assertSame(30, $routine['days']);

        // Attach a critical finding and re-evaluate
        $this->attachFinding($patient, 'Critical', 5.0);

        $critical = $service->recommendDueDate($patient);
        $this->assertSame(3, $critical['days']);
    }

    // -----------------------------------------------------------------------
    // Smart queue
    // -----------------------------------------------------------------------

    public function test_critical_finding_boosts_queue_score()
    {
        $doctor = $this->doctor();
        $patient = $this->patient();
        $this->attachFinding($patient, 'Critical', 5.0);

        $appt = $this->book($doctor, $patient, today()->addDay()->format('Y-m-d'), '10:00');
        $score = app(SmartQueueService::class)->score($appt);

        $this->assertGreaterThanOrEqual(40, $score);
    }

    public function test_smart_queue_ranks_critical_first()
    {
        $doctor = $this->doctor();
        $p1 = $this->patient();
        $p2 = $this->patient();
        $this->attachFinding($p1, 'Critical', 5.0);

        $a1 = $this->book($doctor, $p1, today()->addDay()->format('Y-m-d'), '10:00');
        $a2 = $this->book($doctor, $p2, today()->addDay()->format('Y-m-d'), '10:15');

        $ranked = app(SmartQueueService::class)->rank([$a1, $a2]);

        $this->assertSame($a1->id, $ranked[0]['appointment']->id);
    }

    // -----------------------------------------------------------------------
    // Clinical insights
    // -----------------------------------------------------------------------

    public function test_risk_index_levels()
    {
        $patient = $this->patient();

        $low = app(ClinicalInsightsService::class)->riskIndex($patient);
        $this->assertSame('No Data', $low['level']);

        $this->attachFinding($patient, 'Critical', 5.0);
        $high = app(ClinicalInsightsService::class)->riskIndex($patient);
        $this->assertNotSame('No Data', $high['level']);
        $this->assertSame(1, $high['critical']);
    }

    public function test_z_score_computes_expected_value()
    {
        $patient = $this->patient();
        $finding = $this->attachFinding($patient, 'Normal', 15.0); // range 13.5-17.5 → mid 15.5, sd 1.0

        $z = app(ClinicalInsightsService::class)->zScore($finding);
        $this->assertNotNull($z);
        $this->assertEqualsWithDelta(-0.5, $z, 0.02);
    }

    public function test_outcome_text_mentions_level()
    {
        $patient = $this->patient();
        $this->attachFinding($patient, 'Critical', 5.0);

        $text = app(ClinicalInsightsService::class)->outcomeText($patient);
        $this->assertStringContainsString('Risk assessment', $text);
    }

    // -----------------------------------------------------------------------
    // Search
    // -----------------------------------------------------------------------

    public function test_search_finds_patients_by_name()
    {
        $this->patient(); // 'Test Patient'
        $results = app(SearchService::class)->patients('Test Patient');

        $this->assertNotEmpty($results);
        $this->assertStringContainsString('Test Patient', $results->first()->name);
    }

    // -----------------------------------------------------------------------
    // Payment + QR
    // -----------------------------------------------------------------------

    public function test_cash_payment_marks_order_paid()
    {
        $patient = $this->patient();
        $order = $this->labOrder($patient);

        $result = app(PaymentService::class)->initiate($order, PaymentService::CASH, 500);

        $this->assertTrue($result['success']);
        $this->assertTrue($result['paid']);
        $this->assertSame('Paid', $order->fresh()->payment_status);
        $this->assertNotNull($order->fresh()->payment_ref);
    }

    public function test_disabled_gateway_is_rejected()
    {
        $patient = $this->patient();
        $order = $this->labOrder($patient);

        $result = app(PaymentService::class)->initiate($order, PaymentService::KHALTI, 500);
        $this->assertFalse($result['success']); // not enabled in test env
    }

    public function test_qr_payload_contains_bill_details()
    {
        $patient = $this->patient();
        $order = $this->labOrder($patient);

        $payload = app(PaymentService::class)->qrPayload($order, 500);

        $this->assertSame('BILL', $payload['type']);
        $this->assertSame($order->bill_no, $payload['bill_no']);
        $this->assertSame(500.0, $payload['amount']);
    }

    public function test_qr_code_service_returns_data_uri()
    {
        $qr = app(QrCodeService::class)->dataUri(['hello' => 'world']);
        $this->assertStringStartsWith('data:image/png', $qr);
    }

    // -----------------------------------------------------------------------
    // OPD module pages render
    // -----------------------------------------------------------------------

    public function test_opd_module_pages_render()
    {
        \App\Models\Module::create([
            'id' => 'opd',
            'name' => 'OPD / Appointments',
            'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        ]);

        $user = \App\Models\User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($user)
            ->get('/modules/opd')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get('/modules/opd/appointments')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get('/modules/opd/follow-ups')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get('/modules/opd/doctors')
            ->assertStatus(200);
    }

    public function test_billing_page_renders()
    {
        \App\Models\Module::create([
            'id' => 'patient-administration',
            'name' => 'Patient Administration',
            'icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2',
        ]);

        $user = \App\Models\User::create([
            'name' => 'Admin',
            'username' => 'admin2',
            'email' => 'admin2@test.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($user)
            ->get('/modules/patient-administration/billing')
            ->assertStatus(200);
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    private function attachFinding(Patient $patient, string $flag, float $value): Finding
    {
        $department = \App\Models\TestDepartment::create(['name' => 'Hematology']);

        $test = Test::create([
            'name' => 'Test ' . rand(100, 999),
            'department_id' => $department->id,
            'unit' => 'mg/dl',
            'default_price' => 100,
        ]);

        $param = TestParameter::create([
            'test_id' => $test->id,
            'name' => 'PARAM',
            'unit' => 'mg/dl',
        ]);

        $order = LabOrder::create([
            'lab_no' => 'LT' . rand(10000, 99999),
            'patient_id' => $patient->id,
            'bill_no' => 'BL-' . rand(10000, 99999),
            'bill_date' => now(),
        ]);

        $sample = Sample::create([
            'lab_order_id' => $order->id,
            'test_id' => $test->id,
            'specimen_type' => 'Blood',
            'status' => 'Verified',
        ]);

        return Finding::create([
            'sample_id' => $sample->id,
            'test_parameter_id' => $param->id,
            'result_value' => (string) $value,
            'flag' => $flag,
            'normal_low' => 13.5,
            'normal_high' => 17.5,
            'display_range' => '13.5-17.5 mg/dl',
            'entered_at' => now(),
        ]);
    }

    private function labOrder(Patient $patient): LabOrder
    {
        return LabOrder::create([
            'lab_no' => 'LT' . rand(10000, 99999),
            'patient_id' => $patient->id,
            'bill_no' => 'BL-' . rand(10000, 99999),
            'bill_date' => now(),
            'payment_method' => 'Cash',
            'payment_status' => 'Pending',
        ]);
    }
}
