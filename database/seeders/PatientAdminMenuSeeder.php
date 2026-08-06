<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\NavigationItem;

class PatientAdminMenuSeeder extends Seeder
{
    public function run()
    {
        $module = Module::where('id', 'patient-administration')->first();
        if (!$module) {
            // Create module record if missing
            $module = Module::create([
                'id' => 'patient-administration',
                'name' => 'Patient Administration',
                'icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 3a4 4 0 1 1 0 8a4 4 0 1 1 0-8M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'
            ]);
        }

        // Clear existing items
        NavigationItem::where('module_id', 'patient-administration')->delete();

        $menus = [
            [
                'label' => 'Dashboard', 
                'href' => '/modules/patient-administration', 
                'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'
            ],
            [
                'label' => 'Patient List', 
                'href' => '/modules/patient-administration/list', 
                'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 7a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm3-11h9m-9 3h9m-9 3h9m-9 3h9'
            ],
            [
                'label' => 'Registration', 
                'href' => '/modules/patient-administration/new', 
                'icon' => 'M12 4v16m8-8H4'
            ],
            [
                'label' => 'Setup', 
                'href' => '#', 
                'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z',
                'children' => [
                    ['label' => 'Schemes', 'href' => '#'],
                    ['label' => 'Departments', 'href' => '#'],
                    ['label' => 'Insurance Setup', 'href' => '#'],
                ]
            ],
            [
                'label' => 'Reports', 
                'href' => '#', 
                'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'children' => [
                    ['label' => 'Daily Registration', 'href' => '#'],
                    ['label' => 'Visit Summary', 'href' => '#'],
                    ['label' => 'Demographic Report', 'href' => '#'],
                ]
            ]
        ];

        $orderIndex = 1;
        foreach ($menus as $menu) {
            $parent = NavigationItem::create([
                'module_id' => 'patient-administration',
                'label' => $menu['label'],
                'href' => $menu['href'] ?? '#',
                'icon' => $menu['icon'] ?? '',
                'order_index' => $orderIndex++
            ]);

            if (isset($menu['children'])) {
                $childIndex = 1;
                foreach ($menu['children'] as $child) {
                    NavigationItem::create([
                        'module_id' => 'patient-administration',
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
