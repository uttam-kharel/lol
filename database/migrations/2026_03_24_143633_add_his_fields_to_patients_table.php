<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('title')->nullable()->after('uhid');
            $table->string('first_name')->nullable()->after('title');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('dob_bs')->nullable()->after('age');
            $table->date('dob_ad')->nullable()->after('dob_bs');
            $table->boolean('is_real_dob')->default(true)->after('dob_ad');
            $table->string('marital_status')->nullable()->after('is_real_dob');
            $table->string('email')->nullable()->after('phone');
            $table->string('country')->default('NEPAL')->after('address');
            $table->string('state')->nullable()->after('country');
            $table->string('district')->nullable()->after('state');
            $table->string('municipality')->nullable()->after('district');
            $table->string('ward_no')->nullable()->after('municipality');
            $table->string('relative_name')->nullable()->after('ward_no');
            $table->string('relative_relation')->nullable()->after('relative_name');
            $table->string('relative_contact')->nullable()->after('relative_relation');
            $table->string('scheme')->nullable()->after('relative_contact');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'title', 'first_name', 'last_name', 'dob_bs', 'dob_ad', 'is_real_dob',
                'marital_status', 'email', 'country', 'state', 'district', 'municipality',
                'ward_no', 'relative_name', 'relative_relation', 'relative_contact', 'scheme'
            ]);
        });
    }
};
