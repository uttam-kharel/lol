<?php

namespace App\Livewire\PatientAdmin\Setup;

use App\Models\TestDepartment;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

class DepartmentSetup extends Component
{
    use WithPagination;

    public $search = '';
    public $name = '';
    public $editingId = null;
    public $showModal = false;
    public int $perPage = 15;

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->reset(['name', 'editingId']);
        $this->showModal = true;
    }

    public function edit($id)
    {
        $dept = TestDepartment::findOrFail($id);
        $this->editingId = $dept->id;
        $this->name = $dept->name;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('test_departments', 'name')->ignore($this->editingId),
            ],
        ]);

        if ($this->editingId) {
            TestDepartment::find($this->editingId)->update(['name' => $this->name]);
            $this->dispatch('show-toast', type: 'success', message: 'Department updated successfully.');
        } else {
            TestDepartment::create(['name' => $this->name]);
            $this->dispatch('show-toast', type: 'success', message: 'Department created successfully.');
        }

        $this->showModal = false;
        $this->reset(['name', 'editingId']);
    }

    public function delete($id)
    {
        TestDepartment::findOrFail($id)->delete();
        $this->dispatch('show-toast', type: 'success', message: 'Department deleted successfully.');
    }

    public function render()
    {
        $departments = TestDepartment::where('name', 'ilike', '%' . $this->search . '%')
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.patient-admin.setup.department-setup', [
            'departments' => $departments
        ]);
    }
}
