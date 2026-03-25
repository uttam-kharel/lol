<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_orders', function (Blueprint $table) {
            $table->id();
            $table->string('lab_no')->unique(); // e.g. L26000001
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->string('bill_no')->nullable();
            $table->dateTime('bill_date')->nullable();
            $table->string('referred_by')->nullable();
            $table->string('patient_type')->default('OP'); // OP / IP
            $table->string('patient_from')->nullable(); // OP
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_orders');
    }
};
