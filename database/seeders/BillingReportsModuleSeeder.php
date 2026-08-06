<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\NavigationItem;

/**
 * Adds the top-level Billing and Reports modules (they exist in the navbar
 * config but were missing from the modules table, so /modules/billing and
 * /modules/reports returned 404). Idempotent — safe to re-run.
 */
class BillingReportsModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            [
                'id'    => 'billing',
                'name'  => 'Billing',
                'icon'  => 'M1 4h22v16H1V4zm0 6h22',
                'color' => 'success',
                'description' => 'Invoices · Payments · Receipts',
                'order_index' => 5,
                'menus' => [
                    ['label' => 'Dashboard', 'href' => '/modules/billing', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ],
            ],
            [
                'id'    => 'reports',
                'name'  => 'Reports',
                'icon'  => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'color' => 'info',
                'description' => 'Lab Reports · Summary · Export',
                'order_index' => 6,
                'menus' => [
                    ['label' => 'All Reports', 'href' => '/modules/reports', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['label' => 'Findings Entered', 'href' => '/modules/investigation/report/findings-entered', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => 'Delta Analysis', 'href' => '/modules/investigation/delta-analysis', 'icon' => 'M3 3v18h18M8 17v-5m4 5v-9m4 9v-3'],
                ],
            ],
        ];

        foreach ($modules as $mdata) {
            $module = Module::updateOrCreate(['id' => $mdata['id']], [
                'name'        => $mdata['name'],
                'icon'        => $mdata['icon'],
                'color'       => $mdata['color'],
                'description' => $mdata['description'],
                'order_index' => $mdata['order_index'],
                'is_active'   => true,
            ]);

            NavigationItem::where('module_id', $module->id)->delete();
            foreach ($mdata['menus'] as $navIndex => $nav) {
                NavigationItem::create([
                    'module_id'   => $module->id,
                    'label'       => $nav['label'],
                    'href'        => $nav['href'],
                    'icon'        => $nav['icon'] ?? null,
                    'order_index' => $navIndex,
                ]);
            }
        }
    }
}
