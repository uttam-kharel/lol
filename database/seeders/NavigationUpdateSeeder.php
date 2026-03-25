<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NavigationItem;

class NavigationUpdateSeeder extends Seeder
{
    public function run()
    {
        // Fix Pathology setup URL
        NavigationItem::where('module_id', 'investigation')
            ->where('label', 'Setup')
            ->update([
                'label' => 'Test Setup',
                'href' => '/modules/investigation/test-setup'
            ]);

        // Fix User Setup URL
        NavigationItem::where('module_id', 'user-management')
            ->where('label', 'User Setup')
            ->update([
                'href' => '/modules/user-management/user-setup'
            ]);

        // Fix Roles URL
        NavigationItem::where('module_id', 'user-management')
            ->where('label', 'Roles')
            ->update([
                'label' => 'Role & Permission Setup',
                'href' => '/modules/user-management/role-setup'
            ]);

        // Create Module Setup if not exists
        if (!NavigationItem::where('label', 'Module Setup')->exists()) {
            NavigationItem::create([
                'module_id' => 'user-management',
                'label' => 'Module Setup',
                'href' => '/modules/user-management/module-setup',
                'icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4',
                'order_index' => 10
            ]);
        }

        // Initialize Spatie Permissions
        try {
            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            $permissions = [
                'view findings', 'edit findings', 'verify reports', 
                'dispatch reports', 'manage users', 'manage tests', 
                'manage modules', 'manage roles'
            ];

            foreach ($permissions as $p) {
                \Spatie\Permission\Models\Permission::findOrCreate($p, 'web');
            }

            $adminRole = \Spatie\Permission\Models\Role::findOrCreate('Admin', 'web');
            $adminRole->syncPermissions(\Spatie\Permission\Models\Permission::all());

            \Spatie\Permission\Models\Role::findOrCreate('Pathologist', 'web');
            \Spatie\Permission\Models\Role::findOrCreate('Technician', 'web');

            if ($user = \App\Models\User::first()) {
                $user->assignRole('Admin');
            }
        } catch (\Exception $e) {
            // Models might not exist yet if migrated hasn't run, handle gracefully
        }
    }
}
