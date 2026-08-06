<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\NavigationItem;

class PatientAdminNavigationSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::find('patient-administration');
        if (!$module) return;

        // Clean up existing items to re-seed correctly
        NavigationItem::where('module_id', 'patient-administration')->delete();

        // 1. Dashboard
        NavigationItem::create([
            'module_id' => $module->id,
            'label' => 'Dashboard',
            'href' => '/modules/patient-administration',
            'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11l2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1m-6 0h6',
            'order_index' => 0
        ]);

        // 2. Patient Management Group
        $patientGroup = NavigationItem::create([
            'module_id' => $module->id,
            'label' => 'Patient Management',
            'href' => '#',
            'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            'order_index' => 1
        ]);

        NavigationItem::create([
            'module_id' => $module->id,
            'parent_id' => $patientGroup->id,
            'label' => 'Patient List',
            'href' => '/modules/patient-administration/list',
            'order_index' => 0
        ]);

        NavigationItem::create([
            'module_id' => $module->id,
            'parent_id' => $patientGroup->id,
            'label' => 'New Registration',
            'href' => '/modules/patient-administration/new',
            'order_index' => 1
        ]);

        NavigationItem::create([
            'module_id' => $module->id,
            'parent_id' => $patientGroup->id,
            'label' => 'Billing Counter',
            'href' => '/modules/patient-administration/billing',
            'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            'order_index' => 2
        ]);

        // 3. Setup Group
        $setupGroup = NavigationItem::create([
            'module_id' => $module->id,
            'label' => 'Administrative Setup',
            'href' => '#',
            'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 0 0-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 0 0-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 0 0-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 0 0-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 0 0 1.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z',
            'order_index' => 2
        ]);

        NavigationItem::create([
            'module_id' => $module->id,
            'parent_id' => $setupGroup->id,
            'label' => 'Department Setup',
            'href' => '/modules/patient-administration/department-setup',
            'order_index' => 0
        ]);

        NavigationItem::create([
            'module_id' => $module->id,
            'parent_id' => $setupGroup->id,
            'label' => 'Test / Investigation Setup',
            'href' => '/modules/patient-administration/test-setup',
            'order_index' => 1
        ]);
        
        // Also fix Investigation Setup
        $invModule = Module::find('investigation');
        if ($invModule) {
            $invSetup = NavigationItem::where('module_id', 'investigation')->where('label', 'Setup')->first();
            if ($invSetup) {
                // Add children to Investigation Setup
                NavigationItem::create([
                    'module_id' => 'investigation',
                    'parent_id' => $invSetup->id,
                    'label' => 'Test Setup',
                    'href' => '/modules/investigation/test-setup',
                    'order_index' => 0
                ]);
            }
        }
    }
}
