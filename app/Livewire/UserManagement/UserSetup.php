<?php

namespace App\Livewire\UserManagement;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSetup extends Component
{
    use WithPagination;

    public $search = '';
    public $name = '';
    public $username = '';
    public $email = '';
    public $password = '';
    public $confirmPassword = '';
    public int $perPage = 15;

    public function updatedPerPage()
    {
        $this->resetPage();
    }
    public $subOrg = 'LIS';
    public $branch = '';
    public $selectedRole = '';
    public $isActive = true;
    public $editingId = null;
    public $showModal = false;

    public function create()
    {
        $this->reset(['name', 'username', 'email', 'password', 'confirmPassword', 'selectedRole', 'editingId', 'isActive']);
        $this->subOrg = 'LIS';
        $this->showModal = true;
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->subOrg = $user->sub_org;
        $this->branch = $user->branch;
        $this->isActive = $user->is_active;
        $this->selectedRole = $user->getRoleNames()->first() ?? '';
        $this->showModal = true;
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . $this->editingId,
            'email' => 'nullable|email|max:255|unique:users,email,' . $this->editingId,
            'subOrg' => 'required|string|max:100',
            'branch' => 'nullable|string|max:100',
            'selectedRole' => 'required',
        ];

        if (!$this->editingId) {
            $rules['password'] = 'required|min:4|same:confirmPassword';
        } else {
            $rules['password'] = 'nullable|min:4|same:confirmPassword';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'sub_org' => $this->subOrg,
            'branch' => $this->branch,
            'is_active' => (bool)$this->isActive,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->editingId) {
            $user = User::find($this->editingId);
            $user->update($data);
            $user->syncRoles($this->selectedRole);
            $this->dispatch('show-toast', type: 'success', message: 'User updated successfully.');
        } else {
            $user = User::create($data);
            $user->assignRole($this->selectedRole);
            $this->dispatch('show-toast', type: 'success', message: 'User created successfully.');
        }

        $this->showModal = false;
        $this->reset(['name', 'username', 'email', 'password', 'confirmPassword', 'selectedRole', 'editingId']);
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();
        $this->dispatch('show-toast', type: 'success', message: 'User status updated.');
    }

    public function render()
    {
        $users = User::with('roles')
            ->where(function($q) {
                $q->where('name', 'ilike', '%' . $this->search . '%')
                  ->orWhere('username', 'ilike', '%' . $this->search . '%')
                  ->orWhere('email', 'ilike', '%' . $this->search . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('livewire.user-management.user-setup', [
            'users' => $users,
            'roles' => Role::all()
        ]);
    }
}
