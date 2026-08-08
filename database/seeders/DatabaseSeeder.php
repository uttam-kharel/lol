<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Module;
use App\Models\NavigationItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default Super Admin User
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Super Admin',
            'username' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $modules = [
            [
                'id' => 'investigation',
                'name' => 'Investigation',
                'icon' => 'M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z',
                'color' => 'secondary',
                'description' => 'Dashboard · Pathology · Setup · Display · Billing · Reports',
                'menus' => [
                    ['label' => 'Dashboard', 'href' => '/modules/investigation', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11l2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1m-6 0h6'],
                    ['label' => 'Pathology', 'href' => '/modules/investigation/pathology', 'icon' => 'M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z'],
                    ['label' => 'Setup', 'href' => '/modules/investigation/test-setup', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 0 0-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 0 0-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 0 0-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 0 0-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 0 0 1.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z'],
                ]
            ],
            [
                'id' => 'patient-administration',
                'name' => 'Patient Administration',
                'icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 3a4 4 0 1 1 0 8a4 4 0 1 1 0-8M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
                'color' => 'accent',
                'description' => 'Dashboard · Patient',
                'menus' => [
                    ['label' => 'Dashboard', 'href' => '/modules/patient-administration', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11l2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1m-6 0h6'],
                    ['label' => 'Patient', 'href' => '/modules/patient-administration/list', 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z'],
                ]
            ],
            [
                'id' => 'user-management',
                'name' => 'User Management',
                'icon' => 'M12 4.354a4 4 0 1 1 0 5.292M15 21H3v-1a6 6 0 0 1 12 0v1zm0 0h6v-1a6 6 0 0 0-9-5.197L15 21z',
                'color' => 'warning',
                'description' => 'User Setup · Setup · Audit Logs',
                'menus' => [
                    ['label' => 'User Setup', 'href' => '/modules/user-management/user-setup', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ['label' => 'Roles', 'href' => '/modules/user-management/role-setup', 'icon' => 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z'],
                ]
            ],
            [
                'id' => 'billing',
                'name' => 'Billing',
                'icon' => 'M1 4h22v16H1V4zm0 6h22',
                'color' => 'success',
                'description' => 'Invoices · Payments · Receipts',
                'menus' => [
                    ['label' => 'Dashboard', 'href' => '/modules/billing', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ]
            ],
            [
                'id' => 'reports',
                'name' => 'Reports',
                'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'color' => 'info',
                'description' => 'Lab Reports · Summary · Export',
                'menus' => [
                    ['label' => 'All Reports', 'href' => '/modules/reports', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['label' => 'Findings Entered', 'href' => '/modules/investigation/report/findings-entered', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => 'Delta Analysis', 'href' => '/modules/investigation/delta-analysis', 'icon' => 'M3 3v18h18M8 17v-5m4 5v-9m4 9v-3'],
                ]
            ]
        ];

        foreach ($modules as $modIndex => $mdata) {
            $module = Module::updateOrCreate(['id' => $mdata['id']], [
                'name' => $mdata['name'],
                'icon' => $mdata['icon'],
                'color' => $mdata['color'],
                'description' => $mdata['description'],
                'order_index' => $modIndex
            ]);

            foreach ($mdata['menus'] as $navIndex => $nav) {
                NavigationItem::updateOrCreate([
                    'module_id' => $module->id,
                    'label' => $nav['label']
                ], [
                    'href' => $nav['href'],
                    'icon' => $nav['icon'] ?? null,
                    'order_index' => $navIndex
                ]);
            }
        }

        $this->call([
            DemoDataSeeder::class,
            PatientAdminNavigationSeeder::class,
            LabSystemSeeder::class,
            TestCatalogSeeder::class,
            LabDictionariesSeeder::class,
            LabSetupSeeder::class,
            InvestigationMenuSeeder::class,
            OpdSeeder::class,
            BillingReportsModuleSeeder::class,
            SettingsSeeder::class,
            DashboardDemoSeeder::class,
            DeltaAnalysisDemoSeeder::class,
        ]);
    }
}
