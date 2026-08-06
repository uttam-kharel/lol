<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the laboratory setup / configuration tables that back the
 * Investigation → Setup pages (Allergy, Analyzer, Reagent, Specimen, TAT,
 * Unit, Remark, ...). All tables share a common dictionary shape
 * (name/code/description/display_order/active) plus entity-specific extras.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Give the existing department table the dictionary columns the generic
        // setup manager expects (active + display_order).
        Schema::table('test_departments', function (Blueprint $table) {
            $table->integer('display_order')->default(0)->nullable()->after('name');
            $table->boolean('active')->default(true)->after('display_order');
        });

        // ── Parent dictionaries ────────────────────────────────────────────
        Schema::create('allergy_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('antibiotic_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('analyzers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 50)->nullable();
            $table->string('model')->nullable();
            $table->string('interface_type', 50)->nullable()->comment('socket / file / manual');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('reagents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 50)->nullable();
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // ── Simple dictionaries ────────────────────────────────────────────
        Schema::create('analyte_codes', function (Blueprint $table) {
            $table->id();
            $table->string('analyte_code', 50);
            $table->string('alias_name')->nullable();
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('content')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('specimens', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('methods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('abbreviation', 30)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('tats', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('min_minutes')->default(30);
            $table->integer('max_minutes')->default(120);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('remarks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('content')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('end_notes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('content')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('finding_titles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('content')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('master_departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 30)->nullable();
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('dynamic_stickers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('template_content')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 50)->nullable();
            $table->string('designation')->nullable();
            $table->string('phone', 30)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('report_footers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('content')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('report_formats', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('template_name')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('lab_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('template_content')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('report_configs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('content')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('organisms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('picklist_results', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('test_id')->nullable()->constrained('tests')->nullOnDelete();
            $table->integer('display_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('quality_control_masters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('analyzer_id')->nullable()->constrained('analyzers')->nullOnDelete();
            $table->string('level', 50)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // ── Child tables with FKs ──────────────────────────────────────────
        Schema::create('allergies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('allergy_group_id')->nullable()->constrained('allergy_groups')->nullOnDelete();
            $table->string('description')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('antibiotics', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('antibiotic_group_id')->nullable()->constrained('antibiotic_groups')->nullOnDelete();
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('analyzer_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('analyzer_id')->constrained('analyzers')->cascadeOnDelete();
            $table->string('config_key', 100);
            $table->text('config_value')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('analyzer_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('analyzer_id')->constrained('analyzers')->cascadeOnDelete();
            $table->foreignId('test_id')->nullable()->constrained('tests')->nullOnDelete();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('reagent_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reagent_id')->constrained('reagents')->cascadeOnDelete();
            $table->foreignId('analyzer_id')->nullable()->constrained('analyzers')->nullOnDelete();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $tables = [
            'reagent_mappings',
            'analyzer_mappings',
            'analyzer_configs',
            'antibiotics',
            'allergies',
            'quality_control_masters',
            'picklist_results',
            'organisms',
            'lab_templates',
            'report_configs',
            'report_formats',
            'report_footers',
            'employees',
            'dynamic_stickers',
            'master_departments',
            'finding_titles',
            'end_notes',
            'remarks',
            'tats',
            'units',
            'methods',
            'specimens',
            'containers',
            'comments',
            'categories',
            'analyte_codes',
            'reagents',
            'analyzers',
            'antibiotic_groups',
            'allergy_groups',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }

        // Remove the columns added to the pre-existing department table.
        Schema::table('test_departments', function (Blueprint $table) {
            $table->dropColumn(['display_order', 'active']);
        });
    }
};
