<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sequence_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->comment('Human label e.g. "Lab Order Number"');
            $table->string('entity', 50)->default('lab_order')->comment('What this sequence numbers: lab_order, sample, bill');
            $table->foreignId('department_id')->nullable()->constrained('test_departments')->nullOnDelete();
            $table->string('prefix', 20)->nullable();
            $table->string('suffix', 20)->nullable();
            $table->integer('length')->default(8)->comment('Total length of the numeric portion');
            $table->integer('step')->default(1);
            $table->bigInteger('next_value')->default(1);
            $table->enum('reset_period', ['none', 'daily', 'monthly', 'yearly'])->default('yearly')->comment('How often the counter resets');
            $table->string('reset_key', 10)->nullable()->comment('Snapshot of period key the counter was reset on (e.g. 2026)');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sequence_definitions');
    }
};
