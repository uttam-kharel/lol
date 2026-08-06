<?php

namespace App\Livewire\Setup;

use Livewire\Component;
use App\Models\TestDepartment;
use App\Models\TestGroup;
use App\Models\Test;
use App\Models\TestParameter;
use App\Models\ReferenceRange;

class TestSetup extends Component
{
    public $activeTab = 'departments';
    
    public $departments, $groups, $tests, $parameters, $allParameters, $ranges;
    
    // Form fields
    public $itemId;
    public $name = '';
    public $unit = '';
    public $method = '';
    public $reference_range = '';
    public $default_price = 0;
    public $is_header = false;
    
    // Relations
    public $selectedGroupId = null;
    public $selectedDepartmentId = null;
    public $selectedTestId = null;

    // Reference range fields
    public $rangeId = null;
    public $rangeName = '';
    public $rangeGender = 'Both';
    public $rangeAgeFrom = 0;
    public $rangeAgeFromType = 'Years';
    public $rangeAgeTo = 150;
    public $rangeAgeToType = 'Years';
    public $rangeNormalLow = '';
    public $rangeNormalHigh = '';
    public $rangeCriticalLow = '';
    public $rangeCriticalHigh = '';
    public $rangeDisplayRange = '';

    public $editMode = false;

    public function mount()
    {
        $this->loadData();
    }

    public function render()
    {
        return view('livewire.setup.test-setup');
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetFields();
        // Keep the chosen parameter when returning to the Ranges tab so the
        // table re-appears instantly; only clear it when explicitly reset.
        $this->loadData();
    }

    public function clearParameterForRanges()
    {
        $this->selectedParameterId = null;
        $this->resetRangeFields();
        $this->loadData();
    }

    public function loadData()
    {
        $this->departments = TestDepartment::all();
        $this->groups = TestGroup::all();
        $this->tests = Test::with(['group', 'department', 'parameters'])->get();
        
        if ($this->selectedTestId) {
            $this->parameters = TestParameter::where('test_id', $this->selectedTestId)->orderBy('order_index')->get();
        } else {
            $this->parameters = collect();
        }

        $this->allParameters = TestParameter::with(['test.department', 'referenceRanges'])
            ->where('is_header', false)
            ->orderBy('name')
            ->get();

        $this->ranges = $this->selectedParameterId
            ? ReferenceRange::where('test_parameter_id', $this->selectedParameterId)->orderBy('gender')->orderBy('age_from')->get()
            : collect();
    }

    public $selectedParameterId = null;
    public $rangeSearch = '';

    public function selectParameterForRanges($parameterId)
    {
        $this->selectedParameterId = $parameterId ?: null;
        $this->resetRangeFields();
        $this->loadData();
    }

    public function createRange()
    {
        $this->resetRangeFields();
        $this->rangeId = null;
    }

    public function editRange($id)
    {
        $range = ReferenceRange::findOrFail($id);
        $this->rangeId = $range->id;
        $this->rangeName = $range->name;
        $this->rangeGender = $range->gender;
        $this->rangeAgeFrom = $range->age_from;
        $this->rangeAgeFromType = $range->age_from_type;
        $this->rangeAgeTo = $range->age_to;
        $this->rangeAgeToType = $range->age_to_type;
        $this->rangeNormalLow = $range->normal_low;
        $this->rangeNormalHigh = $range->normal_high;
        $this->rangeCriticalLow = $range->critical_low;
        $this->rangeCriticalHigh = $range->critical_high;
        $this->rangeDisplayRange = $range->display_range;
    }

    public function saveRange()
    {
        $this->validate([
            'selectedParameterId' => 'required',
            'rangeGender' => 'required|in:Male,Female,Both',
        ]);

        ReferenceRange::updateOrCreate(['id' => $this->rangeId], [
            'test_parameter_id' => $this->selectedParameterId,
            'name' => $this->rangeName ?: null,
            'gender' => $this->rangeGender,
            'age_from' => $this->rangeAgeFrom ?: 0,
            'age_from_type' => $this->rangeAgeFromType,
            'age_to' => $this->rangeAgeTo ?: 150,
            'age_to_type' => $this->rangeAgeToType,
            'normal_low' => $this->rangeNormalLow !== '' ? $this->rangeNormalLow : null,
            'normal_high' => $this->rangeNormalHigh !== '' ? $this->rangeNormalHigh : null,
            'critical_low' => $this->rangeCriticalLow !== '' ? $this->rangeCriticalLow : null,
            'critical_high' => $this->rangeCriticalHigh !== '' ? $this->rangeCriticalHigh : null,
            'display_range' => $this->rangeDisplayRange ?: null,
            'active' => true,
        ]);

        $this->resetRangeFields();
        $this->loadData();
    }

    public function deleteRange($id)
    {
        ReferenceRange::findOrFail($id)->delete();
        $this->loadData();
    }

    private function resetRangeFields()
    {
        $this->rangeId = null;
        $this->rangeName = '';
        $this->rangeGender = 'Both';
        $this->rangeAgeFrom = 0;
        $this->rangeAgeFromType = 'Years';
        $this->rangeAgeTo = 150;
        $this->rangeAgeToType = 'Years';
        $this->rangeNormalLow = '';
        $this->rangeNormalHigh = '';
        $this->rangeCriticalLow = '';
        $this->rangeCriticalHigh = '';
        $this->rangeDisplayRange = '';
    }

    public function create()
    {
        $this->resetFields();
        $this->editMode = false;
    }

    public function edit($id)
    {
        $this->itemId = $id;
        $this->editMode = true;

        if ($this->activeTab === 'departments') {
            $this->name = TestDepartment::find($id)->name;
        } elseif ($this->activeTab === 'groups') {
            $this->name = TestGroup::find($id)->name;
        } elseif ($this->activeTab === 'tests') {
            $test = Test::find($id);
            $this->name = $test->name;
            $this->selectedGroupId = $test->group_id;
            $this->selectedDepartmentId = $test->department_id;
            $this->unit = $test->unit;
            $this->method = $test->method;
            $this->default_price = $test->default_price;
        } elseif ($this->activeTab === 'parameters') {
            $param = TestParameter::find($id);
            $this->name = $param->name;
            $this->unit = $param->unit;
            $this->reference_range = $param->reference_range;
            $this->is_header = $param->is_header;
        }
    }

    public function save()
    {
        if ($this->activeTab === 'departments') {
            $this->validate(['name' => 'required|string|max:255']);
            TestDepartment::updateOrCreate(['id' => $this->itemId], ['name' => $this->name]);
        } elseif ($this->activeTab === 'groups') {
            $this->validate(['name' => 'required|string|max:255']);
            TestGroup::updateOrCreate(['id' => $this->itemId], ['name' => $this->name]);
        } elseif ($this->activeTab === 'tests') {
            $this->validate([
                'name' => 'required|string|max:255',
                'selectedDepartmentId' => 'required',
                'selectedGroupId' => 'required'
            ]);
            Test::updateOrCreate(['id' => $this->itemId], [
                'name' => $this->name,
                'department_id' => $this->selectedDepartmentId,
                'group_id' => $this->selectedGroupId,
                'unit' => $this->unit,
                'method' => $this->method,
                'default_price' => $this->default_price ?: 0,
            ]);
        } elseif ($this->activeTab === 'parameters') {
            $this->validate([
                'name' => 'required|string|max:255',
                'selectedTestId' => 'required'
            ]);
            TestParameter::updateOrCreate(['id' => $this->itemId], [
                'name' => $this->name,
                'test_id' => $this->selectedTestId,
                'unit' => $this->unit,
                'reference_range' => $this->reference_range,
                'is_header' => $this->is_header,
                'order_index' => TestParameter::where('test_id', $this->selectedTestId)->max('order_index') + 1
            ]);
        }

        $this->loadData();
        $this->resetFields();
    }

    public function delete($id)
    {
        if ($this->activeTab === 'departments') TestDepartment::find($id)->delete();
        if ($this->activeTab === 'groups') TestGroup::find($id)->delete();
        if ($this->activeTab === 'tests') Test::find($id)->delete();
        if ($this->activeTab === 'parameters') TestParameter::find($id)->delete();
        $this->loadData();
    }

    public function loadParametersForTest($testId)
    {
        $this->selectedTestId = $testId;
        $this->activeTab = 'parameters';
        $this->loadData();
    }

    private function resetFields()
    {
        $this->itemId = null;
        $this->name = '';
        $this->unit = '';
        $this->method = '';
        $this->reference_range = '';
        $this->default_price = 0;
        $this->is_header = false;
        $this->editMode = false;
        
        if ($this->activeTab !== 'parameters') {
            $this->selectedTestId = null;
        }
    }
}
