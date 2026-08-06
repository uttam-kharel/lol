<?php

namespace App\Livewire\Setup;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserSetup extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = '';
    public int $perPage = 15;

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public $userId = null;
    public $name = '';
    public $username = '';
    public $email = '';
    public $password = '';
    public $role = 'Technician';
    public $subOrg = 'LIS';
    public $branch = '';
    public $isActive = true;
    public $editMode = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoleFilter()
    {
        $this->resetPage();
    }

    public function createNew()
    {
        $this->resetFields();
        $this->editMode = false;
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->role = $user->roles->first() ? $user->roles->first()->name : ($user->role ?? 'Technician');
        $this->subOrg = $user->sub_org;
        $this->branch = $user->branch;
        $this->isActive = $user->is_active;
        $this->password = ''; // Don't show password
        $this->editMode = true;
    }

    public function toggleActive($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($this->userId)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($this->userId)],
            'role' => 'required|string|max:50',
            'subOrg' => 'nullable|string',
            'branch' => 'nullable|string',
        ];

        if (!$this->editMode || !empty($this->password)) {
            $rules['password'] = 'required|string|min:8';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'role' => $this->role,
            'sub_org' => $this->subOrg,
            'branch' => $this->branch,
            'is_active' => $this->isActive,
        ];

        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->editMode) {
            $user = User::findOrFail($this->userId);
            $user->update($data);
            if ($this->role) {
                $user->syncRoles([$this->role]);
            }
            session()->flash('message', 'User updated successfully.');
        }
        else {
            $user = User::create($data);
            if ($this->role) {
                $user->assignRole($this->role);
            }
            session()->flash('message', 'User created successfully.');
        }

        $this->resetFields();
    }

    public function delete($id)
    {
        User::findOrFail($id)->delete();
        session()->flash('message', 'User deleted successfully.');
    }

    private function resetFields()
    {
        $this->userId = null;
        $this->name = '';
        $this->username = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'Technician';
        $this->subOrg = 'LIS';
        $this->branch = '';
        $this->isActive = true;
        $this->editMode = false;
    }

    public function render()
    {
        $usersQuery = User::with('roles')
            ->when($this->search, function ($query) {
            $query->where('name', 'ilike', '%' . $this->search . '%')
                ->orWhere('username', 'ilike', '%' . $this->search . '%')
                ->orWhere('email', 'ilike', '%' . $this->search . '%');
        })
            ->when($this->roleFilter, function ($query) {
            $query->where('role', $this->roleFilter)
                ->orWhereHas('roles', function ($q) {
                $q->where('name', $this->roleFilter);
            }
            );
        })
            ->orderBy('id', 'asc');

        return view('livewire.setup.user-setup', [
            'users' => $usersQuery->paginate(15)
        ]);
    }
}
