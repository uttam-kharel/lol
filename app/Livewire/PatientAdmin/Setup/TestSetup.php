<?php

namespace App\Livewire\PatientAdmin\Setup;

use App\Models\Test;
use App\Models\TestDepartment;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

class TestSetup extends Component
{
    use WithPagination;

    public $search = '';
    public $name = '';
    public $price = 0;
    public $group_id = null;
    public $unit = '';
    public $method = '';
    public $editingId = null;
    public $showModal = false;
    public int $perPage = 15;

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->reset(['name', 'price', 'department_id', 'group_id', 'unit', 'method', 'editingId']);
        $this->showModal = true;
    }

    public function edit($id)
    {
        $test = Test::findOrFail($id);
        $this->editingId = $test->id;
        $this->name = $test->name;
        $this->price = $test->default_price;
        $this->department_id = $test->department_id;
        $this->group_id = $test->group_id;
        $this->unit = $test->unit;
        $this->method = $test->method;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tests', 'name')->ignore($this->editingId),
            ],
            'price' => 'required|numeric|min:0',
            'department_id' => 'required|exists:test_departments,id',
            'group_id' => 'nullable|exists:test_groups,id',
            'unit' => 'nullable|string|max:50',
            'method' => 'nullable|string|max:50',
        ]);

        $data = [
            'name' => $this->name,
            'default_price' => $this->price,
            'department_id' => $this->department_id,
            'group_id' => $this->group_id,
            'unit' => $this->unit,
            'method' => $this->method,
        ];

        if ($this->editingId) {
            Test::find($this->editingId)->update($data);
            $this->dispatch('show-toast', type: 'success', message: 'Test updated successfully.');
        } else {
            Test::create($data);
            $this->dispatch('show-toast', type: 'success', message: 'Test created successfully.');
        }

        $this->showModal = false;
        $this->reset(['name', 'price', 'department_id', 'group_id', 'unit', 'method', 'editingId']);
    }

    public function delete($id)
    {
        Test::findOrFail($id)->delete();
        $this->dispatch('show-toast', type: 'success', message: 'Test deleted successfully.');
    }

    public function render()
    {
        $tests = Test::with('department')
            ->where('name', 'ilike', '%' . $this->search . '%')
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.patient-admin.setup.test-setup', [
            'tests' => $tests,
            'departments' => TestDepartment::orderBy('name')->get(),
            'groups' => \App\Models\TestGroup::orderBy('name')->get(),
        ]);
    }
}
