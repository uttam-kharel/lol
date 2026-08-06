<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lab_orders', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('portal_pushed_at'); // Cash | Khalti | eSewa | IME Pay
            $table->string('payment_status')->default('Pending')->after('payment_method'); // Pending | Paid | Failed | Refunded
            $table->string('payment_ref')->nullable()->after('payment_status'); // gateway transaction id
            $table->decimal('paid_amount', 10, 2)->nullable()->after('payment_ref');
            $table->timestamp('paid_at')->nullable()->after('paid_amount');
        });
    }

    public function down(): void
    {
        Schema::table('lab_orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_status', 'payment_ref', 'paid_amount', 'paid_at']);
        });
    }
};
