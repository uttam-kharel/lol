<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\NavigationItem;

class InvestigationMenuSeeder extends Seeder
{
    public function run()
    {
        $investigation = Module::where('id', 'investigation')->first();
        if (!$investigation) {
            $this->command->error('Investigation module not found!');
            return;
        }

        // Clear existing items
        NavigationItem::where('module_id', 'investigation')->delete();

        $menus = [
            ['label' => 'Dashboard', 'href' => '/modules/investigation', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
            ['label' => 'Pathology', 'href' => '/modules/investigation/pathology', 'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'],
            ['label' => 'Setup', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'children' => [
                ['label' => 'Test Setup', 'href' => '/modules/investigation/test-setup'],
                ['label' => 'Allergy', 'href' => '/modules/investigation/lab-setup/allergy'],
                ['label' => 'Allergy Group', 'href' => '/modules/investigation/lab-setup/allergy-group'],
                ['label' => 'Analyte Code', 'href' => '/modules/investigation/lab-setup/analyte-code'],
                ['label' => 'Analyzer', 'href' => '/modules/investigation/lab-setup/analyzer'],
                ['label' => 'Analyzer Configuration', 'href' => '/modules/investigation/lab-setup/analyzer-config'],
                ['label' => 'Analyzer Mapping', 'href' => '/modules/investigation/lab-setup/analyzer-mapping'],
                ['label' => 'Antibiotic', 'href' => '/modules/investigation/lab-setup/antibiotic'],
                ['label' => 'Antibiotic Group', 'href' => '/modules/investigation/lab-setup/antibiotic-group'],
                ['label' => 'Category', 'href' => '/modules/investigation/lab-setup/category'],
                ['label' => 'Comment', 'href' => '/modules/investigation/lab-setup/comment'],
                ['label' => 'Container', 'href' => '/modules/investigation/lab-setup/container'],
                ['label' => 'Department', 'href' => '/modules/investigation/lab-setup/department'],
                ['label' => 'Dynamic Sticker', 'href' => '/modules/investigation/lab-setup/sticker'],
                ['label' => 'Employee', 'href' => '/modules/investigation/lab-setup/employee'],
                ['label' => 'Endnote', 'href' => '/modules/investigation/lab-setup/endnote'],
                ['label' => 'Finding Title', 'href' => '/modules/investigation/lab-setup/finding-title'],
                ['label' => 'Investigation Report', 'href' => '/modules/investigation/lab-setup/report'],
                ['label' => 'Lab Template', 'href' => '/modules/investigation/lab-setup/labtemplate'],
                ['label' => 'Master Department', 'href' => '/modules/investigation/lab-setup/master-department'],
                ['label' => 'Method', 'href' => '/modules/investigation/lab-setup/method'],
                ['label' => 'Organism', 'href' => '/modules/investigation/lab-setup/organism'],
                ['label' => 'Pick List Result', 'href' => '/modules/investigation/lab-setup/pick-list-result'],
                ['label' => 'Quality Control Master', 'href' => '/modules/investigation/lab-setup/quality-control-master'],
                ['label' => 'Reagent', 'href' => '/modules/investigation/lab-setup/reagent'],
                ['label' => 'Reagent Mapping', 'href' => '/modules/investigation/lab-setup/reagent-mapping'],
                ['label' => 'Remarks', 'href' => '/modules/investigation/lab-setup/remarks'],
                ['label' => 'Report Footer', 'href' => '/modules/investigation/lab-setup/report-footer'],
                ['label' => 'Report Format', 'href' => '/modules/investigation/lab-setup/report-format'],
                ['label' => 'Sequence Definition', 'href' => '/modules/investigation/lab-setup/sequence-definition'],
                ['label' => 'Specimen', 'href' => '/modules/investigation/lab-setup/specimen'],
                ['label' => 'TAT', 'href' => '/modules/investigation/lab-setup/tat'],
                ['label' => 'Units', 'href' => '/modules/investigation/lab-setup/unit-of-measure'],
            ]],
            ['label' => 'Display Screen', 'href' => '/modules/investigation/display-screen', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
            ['label' => 'Audit Log', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01', 'children' => [
                ['label' => 'Analyzer Result Audit Log', 'href' => '/modules/investigation/auditlog/analyzer-result'],
                ['label' => 'Lab Template Audit Log', 'href' => '/modules/investigation/auditlog/lab-template'],
                ['label' => 'Reject Cancel Audit Log', 'href' => '/modules/investigation/auditlog/reject-cancel'],
                ['label' => 'Result Entry Audit Log', 'href' => '/modules/investigation/auditlog/result-entry'],
                ['label' => 'Sample Collection Log', 'href' => '/modules/investigation/auditlog/sample-collection'],
            ]],
            ['label' => 'Report', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'children' => [
                ['label' => 'Agent Wise Test', 'href' => '/modules/investigation/report/agent-wise-test'],
                ['label' => 'Analyzer Quality Control', 'href' => '/modules/investigation/report/analyzer-quality-control'],
                ['label' => 'Analyzer Result', 'href' => '/modules/investigation/report/analyzer-result'],
                ['label' => 'Delta Analysis', 'href' => '/modules/investigation/delta-analysis'],
                ['label' => 'Analytics', 'href' => '/modules/investigation/analytics'],
                ['label' => 'Findings Entered', 'href' => '/modules/investigation/report/findings-entered'],
                ['label' => 'Department Wise Collection', 'href' => '/modules/investigation/report/department-wise-collection'],
                ['label' => 'Diagnosis Data Analysis(H/R)', 'href' => '/modules/investigation/report/hranalysis'],
                ['label' => 'Microbiology Culture', 'href' => '/modules/investigation/report/microbiology-culture'],
                ['label' => 'Number Of Test Done', 'href' => '/modules/investigation/report/test-done-on'],
                ['label' => 'Outsource Sample', 'href' => '/modules/investigation/report/outsource-sample'],
                ['label' => 'Patient Test Details', 'href' => '/modules/investigation/report/patient-test-details'],
                ['label' => 'Test Reference', 'href' => '/modules/investigation/report/test-reference'],
                ['label' => 'Turn Around Time', 'href' => '/modules/investigation/report/tat'],
                ['label' => 'Workflow Status', 'href' => '/modules/investigation/report/workflow-status'],
                ['label' => 'Worklist', 'href' => '/modules/investigation/report/worklist'],
            ]]
        ];

        $orderIndex = 1;
        foreach ($menus as $menu) {
            $parent = NavigationItem::create([
                'module_id' => 'investigation',
                'label' => $menu['label'],
                'href' => $menu['href'] ?? '#',
                'icon' => $menu['icon'] ?? '',
                'order_index' => $orderIndex++
            ]);

            if (isset($menu['children'])) {
                $childIndex = 1;
                foreach ($menu['children'] as $child) {
                    NavigationItem::create([
                        'module_id' => 'investigation',
                        'parent_id' => $parent->id,
                        'label' => $child['label'],
                        'href' => $child['href'] ?? '#',
                        'order_index' => $childIndex++
                    ]);
                }
            }
        }
    }
}
