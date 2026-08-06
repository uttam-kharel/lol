<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Portal login credentials generated when a patient is registered.
 * portal_password holds a bcrypt hash — the plaintext is only ever sent to the
 * public portal once at registration time.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('portal_username')->nullable()->after('email');
            $table->string('portal_password')->nullable()->after('portal_username');
            $table->timestamp('portal_synced_at')->nullable()->after('portal_password');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['portal_username', 'portal_password', 'portal_synced_at']);
        });
    }
};
