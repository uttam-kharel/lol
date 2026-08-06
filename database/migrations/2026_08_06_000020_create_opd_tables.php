<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Doctors ────────────────────────────────────────────────────────────
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialization')->nullable();
            $table->string('department')->nullable();
            $table->decimal('consultation_fee', 10, 2)->default(0);
            $table->unsignedSmallInteger('slot_minutes')->default(15);
            $table->time('work_start')->default('09:00:00');
            $table->time('work_end')->default('17:00:00');
            $table->json('work_days')->nullable(); // [1..7] Monday=1
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // ── Appointments ───────────────────────────────────────────────────────
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->date('appointment_date');
            $table->time('start_time');
            $table->unsignedSmallInteger('duration_minutes')->default(15);
            $table->string('type')->default('New');          // New | Follow-up
            $table->string('status')->default('Booked');     // Booked | Arrived | In Consultation | Completed | Cancelled | No Show
            $table->string('priority')->default('Normal');   // Normal | Urgent | Critical
            $table->unsignedInteger('token_no')->nullable();
            $table->string('reason')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['doctor_id', 'appointment_date', 'status']);
            $table->index(['patient_id', 'appointment_date']);
        });

        // ── Follow-ups ─────────────────────────────────────────────────────────
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->date('due_date');
            $table->string('reason')->nullable();
            $table->string('status')->default('Pending');    // Pending | Completed | Cancelled
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follow_ups');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('doctors');
    }
};
