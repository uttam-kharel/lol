<?php

namespace App\Services;

use App\Models\LabSetupItem;

/**
 * Config-driven registry for the Investigation → Setup pages.
 *
 * Each entity maps to a dictionary table (backed by LabSetupItem via
 * setTable()) and describes the form fields, list columns and searchable
 * fields. The generic LabSetupManager Livewire component renders CRUD for any
 * registered entity, so adding a new setup page is a one-line change here.
 */
class LabSetupRegistry
{
    /**
     * All registered setup entities keyed by URL slug.
     *
     * @return array<string, array{
     *     label: string,
     *     table: string,
     *     icon: string,
     *     fields: array<string, array{label: string, type: string, required?: bool, searchable?: bool, options?: array, placeholder?: string}>,
     *     list: array<int, string>,
     *     search: array<int, string>
     * }>
     */
    public static function entities(): array
    {
        $text = fn (string $label, array $extra = []) => $extra + ['label' => $label, 'type' => 'text'];
        $area = fn (string $label, array $extra = []) => $extra + ['label' => $label, 'type' => 'textarea'];
        $num  = fn (string $label, array $extra = []) => $extra + ['label' => $label, 'type' => 'number'];
        $sel  = fn (string $label, string $table, array $extra = []) => $extra + [
            'label' => $label,
            'type' => 'select',
            'options' => ['table' => $table, 'label' => 'name'],
        ];
        $active = ['active' => ['label' => 'Active', 'type' => 'toggle']];
        $order  = ['display_order' => ['label' => 'Display Order', 'type' => 'number']];

        return [
            'allergy' => [
                'label' => 'Allergy',
                'table' => 'allergies',
                'icon' => 'M11 3.055A9 9 0 1020.945 13H11V3.055zM20.488 9H15V3.512A9.025 9.025 0 0120.488 9z',
                'fields' => [
                    'name' => $text('Allergy Name', ['required' => true, 'searchable' => true]),
                    'allergy_group_id' => $sel('Allergy Group', 'allergy_groups'),
                    'description' => $area('Description'),
                    ...$order,
                    ...$active,
                ],
                'list' => ['name', 'allergy_group_id', 'description', 'active'],
                'search' => ['name', 'description'],
            ],

            'allergy-group' => [
                'label' => 'Allergy Group',
                'table' => 'allergy_groups',
                'icon' => 'M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1M9 13h1m4 0h1',
                'fields' => [
                    'name' => $text('Group Name', ['required' => true, 'searchable' => true]),
                    'description' => $area('Description'),
                    ...$order,
                    ...$active,
                ],
                'list' => ['name', 'description', 'display_order', 'active'],
                'search' => ['name'],
            ],

            'analyte-code' => [
                'label' => 'Analyte Code',
                'table' => 'analyte_codes',
                'icon' => 'M7 8h10M7 12h10M7 16h6M9 3h6a2 2 0 012 2v14a2 2 0 01-2 2H9a2 2 0 01-2-2V5a2 2 0 012-2z',
                'fields' => [
                    'analyte_code' => $text('Analyte Code', ['required' => true, 'searchable' => true]),
                    'alias_name' => $text('Alias Name', ['searchable' => true]),
                    'description' => $area('Description'),
                    ...$active,
                ],
                'list' => ['analyte_code', 'alias_name', 'description', 'active'],
                'search' => ['analyte_code', 'alias_name'],
            ],

            'analyzer' => [
                'label' => 'Analyzer',
                'table' => 'analyzers',
                'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                'fields' => [
                    'name' => $text('Analyzer Name', ['required' => true, 'searchable' => true]),
                    'code' => $text('Code', ['searchable' => true]),
                    'model' => $text('Model'),
                    'interface_type' => [
                        'label' => 'Interface Type',
                        'type' => 'select',
                        'options' => ['list' => ['socket' => 'Socket', 'file' => 'File', 'manual' => 'Manual']],
                        'placeholder' => '— Select —',
                    ],
                    ...$active,
                ],
                'list' => ['name', 'code', 'model', 'interface_type', 'active'],
                'search' => ['name', 'code'],
            ],

            'analyzer-config' => [
                'label' => 'Analyzer Configuration',
                'table' => 'analyzer_configs',
                'icon' => 'M4 21v-7m0-4V3m8 18v-9m0-4V3m8 18v-5m0-4V3M1 14h6m2-6h6m2 8h6',
                'fields' => [
                    'analyzer_id' => $sel('Analyzer', 'analyzers', ['required' => true]),
                    'config_key' => $text('Config Key', ['required' => true, 'searchable' => true]),
                    'config_value' => $area('Config Value'),
                    ...$active,
                ],
                'list' => ['analyzer_id', 'config_key', 'config_value', 'active'],
                'search' => ['config_key'],
            ],

            'analyzer-mapping' => [
                'label' => 'Analyzer Mapping',
                'table' => 'analyzer_mappings',
                'icon' => 'M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3m0 18h3a2 2 0 002-2v-3M3 16v3a2 2 0 002 2h3',
                'fields' => [
                    'analyzer_id' => $sel('Analyzer', 'analyzers', ['required' => true]),
                    'test_id' => $sel('Test', 'tests'),
                    ...$active,
                ],
                'list' => ['analyzer_id', 'test_id', 'active'],
                'search' => [],
            ],

            'antibiotic' => [
                'label' => 'Antibiotic',
                'table' => 'antibiotics',
                'icon' => 'M12 6v6m0 0l3-3m-3 3l-3-3m0 9h6M12 21a9 9 0 110-18 9 9 0 010 18z',
                'fields' => [
                    'name' => $text('Antibiotic Name', ['required' => true, 'searchable' => true]),
                    'antibiotic_group_id' => $sel('Antibiotic Group', 'antibiotic_groups'),
                    'description' => $area('Description'),
                    ...$active,
                ],
                'list' => ['name', 'antibiotic_group_id', 'description', 'active'],
                'search' => ['name'],
            ],

            'antibiotic-group' => [
                'label' => 'Antibiotic Group',
                'table' => 'antibiotic_groups',
                'icon' => 'M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1M9 13h1m4 0h1',
                'fields' => [
                    'name' => $text('Group Name', ['required' => true, 'searchable' => true]),
                    'description' => $area('Description'),
                    ...$active,
                ],
                'list' => ['name', 'description', 'active'],
                'search' => ['name'],
            ],

            'category' => [
                'label' => 'Category',
                'table' => 'categories',
                'icon' => 'M4 5h16v14H4zM8 9h8m-8 3h8m-8 3h4',
                'fields' => [
                    'name' => $text('Category Name', ['required' => true, 'searchable' => true]),
                    'description' => $area('Description'),
                    ...$order,
                    ...$active,
                ],
                'list' => ['name', 'description', 'display_order', 'active'],
                'search' => ['name'],
            ],

            'comment' => [
                'label' => 'Comment',
                'table' => 'comments',
                'icon' => 'M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z',
                'fields' => [
                    'name' => $text('Comment Title', ['required' => true, 'searchable' => true]),
                    'content' => $area('Comment Text'),
                    ...$active,
                ],
                'list' => ['name', 'content', 'active'],
                'search' => ['name'],
            ],

            'container' => [
                'label' => 'Container',
                'table' => 'containers',
                'icon' => 'M4 4h16v6a2 2 0 010 4v6H4v-6a2 2 0 010-4V4zM12 8v8',
                'fields' => [
                    'name' => $text('Container Name', ['required' => true, 'searchable' => true]),
                    'description' => $area('Description'),
                    ...$active,
                ],
                'list' => ['name', 'description', 'active'],
                'search' => ['name'],
            ],

            'department' => [
                'label' => 'Department',
                'table' => 'test_departments',
                'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m4 0h1M9 11h1m4 0h1',
                'fields' => [
                    'name' => $text('Department Name', ['required' => true, 'searchable' => true]),
                ],
                'list' => ['name', 'active'],
                'search' => ['name'],
            ],

            'sticker' => [
                'label' => 'Dynamic Sticker',
                'table' => 'dynamic_stickers',
                'icon' => 'M12 21a9 9 0 110-18 9 9 0 010 18zM12 8v8M8 12h8',
                'fields' => [
                    'name' => $text('Sticker Name', ['required' => true, 'searchable' => true]),
                    'template_content' => $area('Template Content'),
                    ...$active,
                ],
                'list' => ['name', 'template_content', 'active'],
                'search' => ['name'],
            ],

            'employee' => [
                'label' => 'Employee',
                'table' => 'employees',
                'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
                'fields' => [
                    'name' => $text('Employee Name', ['required' => true, 'searchable' => true]),
                    'code' => $text('Code', ['searchable' => true]),
                    'designation' => $text('Designation'),
                    'phone' => $text('Phone'),
                    ...$active,
                ],
                'list' => ['name', 'code', 'designation', 'phone', 'active'],
                'search' => ['name', 'code'],
            ],

            'endnote' => [
                'label' => 'Endnote',
                'table' => 'end_notes',
                'icon' => 'M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z',
                'fields' => [
                    'name' => $text('Endnote Title', ['required' => true, 'searchable' => true]),
                    'content' => $area('Endnote Text'),
                    ...$active,
                ],
                'list' => ['name', 'content', 'active'],
                'search' => ['name'],
            ],

            'finding-title' => [
                'label' => 'Finding Title',
                'table' => 'finding_titles',
                'icon' => 'M4 5h16M4 9h16M4 13h10M4 17h6M14 13l4 4m0-4l-4 4',
                'fields' => [
                    'name' => $text('Title', ['required' => true, 'searchable' => true]),
                    'content' => $area('Content'),
                    ...$active,
                ],
                'list' => ['name', 'content', 'active'],
                'search' => ['name'],
            ],

            'report' => [
                'label' => 'Investigation Report',
                'table' => 'report_configs',
                'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'fields' => [
                    'name' => $text('Report Name', ['required' => true, 'searchable' => true]),
                    'content' => $area('Report Content'),
                    ...$active,
                ],
                'list' => ['name', 'content', 'active'],
                'search' => ['name'],
            ],

            'labtemplate' => [
                'label' => 'Lab Template',
                'table' => 'lab_templates',
                'icon' => 'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M16 13H8m8 4H8m2-8H8',
                'fields' => [
                    'name' => $text('Template Name', ['required' => true, 'searchable' => true]),
                    'template_content' => $area('Template Content'),
                    ...$active,
                ],
                'list' => ['name', 'template_content', 'active'],
                'search' => ['name'],
            ],

            'master-department' => [
                'label' => 'Master Department',
                'table' => 'master_departments',
                'icon' => 'M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1M9 13h1m4 0h1',
                'fields' => [
                    'name' => $text('Department Name', ['required' => true, 'searchable' => true]),
                    'code' => $text('Code', ['searchable' => true]),
                    'description' => $area('Description'),
                    ...$active,
                ],
                'list' => ['name', 'code', 'description', 'active'],
                'search' => ['name', 'code'],
            ],

            'method' => [
                'label' => 'Method',
                'table' => 'methods',
                'icon' => 'M4 21v-7m0-4V3m8 18v-9m0-4V3m8 18v-5m0-4V3M1 14h6m2-6h6m2 8h6',
                'fields' => [
                    'name' => $text('Method Name', ['required' => true, 'searchable' => true]),
                    'description' => $area('Description'),
                    ...$active,
                ],
                'list' => ['name', 'description', 'active'],
                'search' => ['name'],
            ],

            'organism' => [
                'label' => 'Organism',
                'table' => 'organisms',
                'icon' => 'M12 21a9 9 0 110-18 9 9 0 010 18zM12 8v8M8 12h8',
                'fields' => [
                    'name' => $text('Organism Name', ['required' => true, 'searchable' => true]),
                    'description' => $area('Description'),
                    ...$active,
                ],
                'list' => ['name', 'description', 'active'],
                'search' => ['name'],
            ],

            'pick-list-result' => [
                'label' => 'Pick List Result',
                'table' => 'picklist_results',
                'icon' => 'M9 11l3 3L22 4M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11',
                'fields' => [
                    'name' => $text('Pick List Value', ['required' => true, 'searchable' => true]),
                    'test_id' => $sel('Test', 'tests'),
                    ...$order,
                    ...$active,
                ],
                'list' => ['name', 'test_id', 'display_order', 'active'],
                'search' => ['name'],
            ],

            'quality-control-master' => [
                'label' => 'Quality Control Master',
                'table' => 'quality_control_masters',
                'icon' => 'M9 12l2 2 4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                'fields' => [
                    'name' => $text('QC Name', ['required' => true, 'searchable' => true]),
                    'analyzer_id' => $sel('Analyzer', 'analyzers'),
                    'level' => $text('Level'),
                    ...$active,
                ],
                'list' => ['name', 'analyzer_id', 'level', 'active'],
                'search' => ['name'],
            ],

            'reagent' => [
                'label' => 'Reagent',
                'table' => 'reagents',
                'icon' => 'M4 4h16v6a2 2 0 010 4v6H4v-6a2 2 0 010-4V4zM12 8v8',
                'fields' => [
                    'name' => $text('Reagent Name', ['required' => true, 'searchable' => true]),
                    'code' => $text('Code', ['searchable' => true]),
                    'description' => $area('Description'),
                    ...$active,
                ],
                'list' => ['name', 'code', 'description', 'active'],
                'search' => ['name', 'code'],
            ],

            'reagent-mapping' => [
                'label' => 'Reagent Mapping',
                'table' => 'reagent_mappings',
                'icon' => 'M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3m0 18h3a2 2 0 002-2v-3M3 16v3a2 2 0 002 2h3',
                'fields' => [
                    'reagent_id' => $sel('Reagent', 'reagents', ['required' => true]),
                    'analyzer_id' => $sel('Analyzer', 'analyzers'),
                    ...$active,
                ],
                'list' => ['reagent_id', 'analyzer_id', 'active'],
                'search' => [],
            ],

            'remarks' => [
                'label' => 'Remarks',
                'table' => 'remarks',
                'icon' => 'M12 3l1.912 5.813a2 2 0 001.275 1.275L21 12l-5.813 1.912a2 2 0 00-1.275 1.275L12 21l-1.912-5.813a2 2 0 00-1.275-1.275L3 12l5.813-1.912a2 2 0 001.275-1.275L12 3z',
                'fields' => [
                    'name' => $text('Remark Title', ['required' => true, 'searchable' => true]),
                    'content' => $area('Remark Text'),
                    ...$active,
                ],
                'list' => ['name', 'content', 'active'],
                'search' => ['name'],
            ],

            'report-footer' => [
                'label' => 'Report Footer',
                'table' => 'report_footers',
                'icon' => 'M3 21h18M5 21V7l7-4 7 4v14',
                'fields' => [
                    'name' => $text('Footer Name', ['required' => true, 'searchable' => true]),
                    'content' => $area('Footer Content'),
                    ...$active,
                ],
                'list' => ['name', 'content', 'active'],
                'search' => ['name'],
            ],

            'report-format' => [
                'label' => 'Report Format',
                'table' => 'report_formats',
                'icon' => 'M4 5h16M4 9h16M4 13h10M4 17h6M14 13l4 4m0-4l-4 4',
                'fields' => [
                    'name' => $text('Format Name', ['required' => true, 'searchable' => true]),
                    'template_name' => $text('Template Name'),
                    ...$active,
                ],
                'list' => ['name', 'template_name', 'active'],
                'search' => ['name'],
            ],

            'sequence-definition' => [
                'label' => 'Sequence Definition',
                'table' => 'sequence_definitions',
                'icon' => 'M4 6h16M4 12h16M4 18h10M8 3v6m4-6v6',
                'fields' => [
                    'name' => $text('Sequence Name', ['required' => true, 'searchable' => true]),
                    'entity' => [
                        'label' => 'Entity',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['list' => ['lab_order' => 'Lab Order', 'sample' => 'Sample', 'bill' => 'Bill']],
                    ],
                    'prefix' => $text('Prefix'),
                    'suffix' => $text('Suffix'),
                    'length' => $num('Number Length', ['required' => true]),
                    'step' => $num('Step'),
                    'next_value' => $num('Next Value'),
                    'reset_period' => [
                        'label' => 'Reset Period',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['list' => ['none' => 'None', 'daily' => 'Daily', 'monthly' => 'Monthly', 'yearly' => 'Yearly']],
                    ],
                    ...$active,
                ],
                'list' => ['name', 'entity', 'prefix', 'next_value', 'active'],
                'search' => ['name'],
            ],

            'specimen' => [
                'label' => 'Specimen',
                'table' => 'specimens',
                'icon' => 'M12 21a9 9 0 110-18 9 9 0 010 18zM12 8v8M8 12h8',
                'fields' => [
                    'name' => $text('Specimen Name', ['required' => true, 'searchable' => true]),
                    'description' => $area('Description'),
                    ...$active,
                ],
                'list' => ['name', 'description', 'active'],
                'search' => ['name'],
            ],

            'tat' => [
                'label' => 'TAT',
                'table' => 'tats',
                'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                'fields' => [
                    'name' => $text('TAT Name', ['required' => true, 'searchable' => true]),
                    'min_minutes' => $num('Min (minutes)', ['required' => true]),
                    'max_minutes' => $num('Max (minutes)', ['required' => true]),
                    ...$active,
                ],
                'list' => ['name', 'min_minutes', 'max_minutes', 'active'],
                'search' => ['name'],
            ],

            'unit-of-measure' => [
                'label' => 'Units',
                'table' => 'units',
                'icon' => 'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01',
                'fields' => [
                    'name' => $text('Unit Name', ['required' => true, 'searchable' => true]),
                    'abbreviation' => $text('Abbreviation', ['searchable' => true]),
                    ...$active,
                ],
                'list' => ['name', 'abbreviation', 'active'],
                'search' => ['name', 'abbreviation'],
            ],
        ];
    }

    /**
     * Get one entity definition or throw for unknown slugs.
     */
    public static function get(string $slug): array
    {
        $entities = static::entities();

        if (!isset($entities[$slug])) {
            abort(404, "Unknown setup entity: {$slug}");
        }

        return $entities[$slug];
    }

    /**
     * Build a query builder for an entity's table (LabSetupItem + setTable).
     */
    public static function query(string $slug): \Illuminate\Database\Eloquent\Builder
    {
        $entity = static::get($slug);

        return (new LabSetupItem())->setTable($entity['table'])->newQuery();
    }

    /**
     * Resolve the option map for a select field (from another table or a list).
     */
    public static function optionMap(array $field): array
    {
        $options = $field['options'] ?? [];

        if (isset($options['list'])) {
            return $options['list'];
        }

        $table = $options['table'] ?? null;
        if (!$table) {
            return [];
        }

        return (new LabSetupItem())->setTable($table)->newQuery()
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

}
