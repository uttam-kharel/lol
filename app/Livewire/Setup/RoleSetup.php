<?php

namespace App\Livewire\Setup;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Validation\RoleSetupRules;
use Illuminate\Support\Facades\Validator;

class RoleSetup extends Component
{
    public $roles;
    public $activeRoleId = null;
    public $privileges = []; // stores boolean state binding for checkboxes
    
    public $tree = [
        'Pharmacy' => [],
        'Admission And Discharge' => [],
        'Investigation' => [
            'Dashboard' => [
                'Outsourced', 'Refund', 'Revenue', 'Status Count', 'Collection', 'Analyzer Status', 'Test Count', 'TAT'
            ],
            'Setup' => [
                'Antibiotic Group', 'Analyzer', 'Endnote', 'Finding Title', 'Master Department', 'Investigation Report'
            ]
        ]
    ];

    public function mount()
    {
        $this->roles = Role::orderBy('id')->get();
        if ($this->roles->count() > 0) {
            $this->activeRoleId = $this->roles->first()->id;
            $this->loadPrivileges();
        }
    }

    public function updatedActiveRoleId()
    {
        $this->loadPrivileges();
    }

    public function loadPrivileges()
    {
        $this->privileges = [];
        if (!$this->activeRoleId) return;

        $role = Role::findById($this->activeRoleId);
        $rolePerms = $role->permissions->pluck('name')->toArray();

        foreach ($this->tree as $module => $submodules) {
            $modKey = \Illuminate\Support\Str::slug($module);
            if (empty($submodules)) {
                $this->assignPrivilegeDefaults($modKey, $rolePerms);
            } else {
                foreach ($submodules as $submodule => $leaves) {
                    $subKey = \Illuminate\Support\Str::slug($submodule);
                    foreach ($leaves as $leaf) {
                        $leafKey = \Illuminate\Support\Str::slug($leaf);
                        $path = "{$modKey}.{$subKey}.{$leafKey}";
                        $this->assignPrivilegeDefaults($path, $rolePerms);
                    }
                }
            }
        }
    }

    private function assignPrivilegeDefaults($path, $rolePerms)
    {
        $actions = ['create', 'read', 'update', 'delete'];
        foreach ($actions as $action) {
            $permName = "{$action}_{$path}";
            // array dot notation trick for livewire
            \Illuminate\Support\Arr::set($this->privileges, "{$path}.{$action}", in_array($permName, $rolePerms));
        }
    }

    public function save()
    {
        $validator = Validator::make(['activeRoleId' => $this->activeRoleId], RoleSetupRules::save());
        if ($validator->fails()) {
            session()->flash('message', 'Please select a valid role to configure privileges.');
            return;
        }

        try {
            $role = Role::findById($this->activeRoleId);
        } catch (\Exception $e) {
            session()->flash('message', 'Selected role not found.');
            return;
        }

        $selectedPerms = [];
        $actions = ['create', 'read', 'update', 'delete'];

        foreach ($this->tree as $module => $submodules) {
            $modKey = \Illuminate\Support\Str::slug($module);
            if (empty($submodules)) {
                foreach ($actions as $action) {
                    if (\Illuminate\Support\Arr::get($this->privileges, "{$modKey}.{$action}")) {
                        $selectedPerms[] = "{$action}_{$modKey}";
                    }
                }
            } else {
                foreach ($submodules as $submodule => $leaves) {
                    $subKey = \Illuminate\Support\Str::slug($submodule);
                    foreach ($leaves as $leaf) {
                        $leafKey = \Illuminate\Support\Str::slug($leaf);
                        $path = "{$modKey}.{$subKey}.{$leafKey}";
                        
                        foreach ($actions as $action) {
                            if (\Illuminate\Support\Arr::get($this->privileges, "{$path}.{$action}")) {
                                $selectedPerms[] = "{$action}_{$path}";
                            }
                        }
                    }
                }
            }
        }

        // Ensure all these permissions actually exist in Spatie database
        foreach ($selectedPerms as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        // Sync role
        $role->syncPermissions($selectedPerms);

        session()->flash('message', "Privileges updated for {$role->name} successfully.");
    }

    public function render()
    {
        return view('livewire.setup.role-setup');
    }
}
