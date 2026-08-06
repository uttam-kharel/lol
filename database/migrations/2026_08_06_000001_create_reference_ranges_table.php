<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reference_ranges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_parameter_id')->constrained('test_parameters')->cascadeOnDelete();
            $table->string('name', 255)->nullable()->comment('Human label e.g. "Adult Male"');
            $table->enum('gender', ['Male', 'Female', 'Both'])->default('Both');
            $table->integer('age_from')->default(0);
            $table->enum('age_from_type', ['Days', 'Months', 'Years'])->default('Years');
            $table->integer('age_to')->default(150);
            $table->enum('age_to_type', ['Days', 'Months', 'Years'])->default('Years');
            $table->decimal('normal_low', 12, 4)->nullable();
            $table->decimal('normal_high', 12, 4)->nullable();
            $table->decimal('critical_low', 12, 4)->nullable();
            $table->decimal('critical_high', 12, 4)->nullable();
            $table->string('display_range', 255)->nullable()->comment('Reportable range string e.g. "13-18" or "< 14.0"');
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['test_parameter_id', 'gender', 'active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reference_ranges');
    }
};
