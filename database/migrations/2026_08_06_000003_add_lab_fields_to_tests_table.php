<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->string('abbreviation', 20)->nullable()->after('name');
            $table->enum('result_type', ['numeric', 'calculated', 'picklist', 'freetext', 'heading', 'organism'])
                ->default('numeric')
                ->after('method')
                ->comment('How the result is entered/interpreted');
            $table->integer('decimal_precision')->nullable()->after('result_type');
            $table->boolean('show_flag')->default(true)->after('decimal_precision')->comment('Show H/L flag on report');
            $table->decimal('delta_deviation', 12, 4)->nullable()->after('show_flag')->comment('% deviation vs previous result that flags a delta');
        });
    }

    public function down(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->dropColumn(['abbreviation', 'result_type', 'decimal_precision', 'show_flag', 'delta_deviation']);
        });
    }
};
