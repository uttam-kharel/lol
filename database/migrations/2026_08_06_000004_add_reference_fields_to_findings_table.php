<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('findings', function (Blueprint $table) {
            $table->foreignId('reference_range_id')->nullable()->after('test_parameter_id')
                ->constrained('reference_ranges')->nullOnDelete();
            $table->decimal('normal_low', 12, 4)->nullable()->after('reference_range_id');
            $table->decimal('normal_high', 12, 4)->nullable()->after('normal_low');
            $table->decimal('critical_low', 12, 4)->nullable()->after('normal_high');
            $table->decimal('critical_high', 12, 4)->nullable()->after('critical_low');
            $table->string('display_range', 255)->nullable()->after('critical_high');
            $table->boolean('abnormal')->default(false)->after('flag');
            $table->decimal('delta_deviation_value', 12, 4)->nullable()->after('abnormal')
                ->comment('Computed % deviation vs the patient previous result');
            $table->json('delta_previous')->nullable()->after('delta_deviation_value')
                ->comment('Snapshot of previous finding used for delta analysis');
        });
    }

    public function down(): void
    {
        Schema::table('findings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reference_range_id');
            $table->dropColumn([
                'normal_low', 'normal_high', 'critical_low', 'critical_high',
                'display_range', 'abnormal', 'delta_deviation_value', 'delta_previous',
            ]);
        });
    }
};
