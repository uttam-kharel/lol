<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->nullable()->constrained('test_groups')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('test_departments')->nullOnDelete();
            $table->string('name');
            $table->string('unit')->nullable();
            $table->string('method')->nullable();
            $table->decimal('default_price', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};
