<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->boolean('is_tg')->default(false)->after('last_name');
            $table->boolean('is_mlc')->default(false)->after('relative_contact');
            $table->string('mlc_type')->nullable()->after('is_mlc');
            $table->decimal('opd_charge', 10, 2)->default(0)->after('scheme');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['is_tg', 'is_mlc', 'mlc_type', 'opd_charge']);
        });
    }
};
