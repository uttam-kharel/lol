<?php

namespace App\Livewire\Setup;

use Livewire\Component;
use App\Models\Module;
use App\Models\NavigationItem;

class ModuleSetup extends Component
{
    public $modules;
    public $editMode = false;
    
    // Form fields for Module
    public $moduleId = '';
    public $name = '';
    public $icon = '';
    public $color = 'primary';
    public $description = '';
    public $order_index = 0;

    protected $rules = [
        'moduleId' => 'required|string',
        'name' => 'required|string',
        'icon' => 'required|string',
        'color' => 'required|string',
        'order_index' => 'integer'
    ];

    public function mount()
    {
        $this->loadModules();
    }

    public function loadModules()
    {
        $this->modules = Module::orderBy('order_index')->get();
    }

    public function create()
    {
        $this->resetFields();
        $this->editMode = false;
    }

    public function edit($id)
    {
        $module = Module::find($id);
        $this->moduleId = $module->id;
        $this->name = $module->name;
        $this->icon = $module->icon;
        $this->color = $module->color;
        $this->description = $module->description;
        $this->order_index = $module->order_index;
        $this->editMode = true;
    }

    public function save()
    {
        $this->validate();

        Module::updateOrCreate(
            ['id' => $this->moduleId],
            [
                'name' => $this->name,
                'icon' => $this->icon,
                'color' => $this->color,
                'description' => $this->description,
                'order_index' => $this->order_index,
                'is_active' => true,
            ]
        );

        $this->loadModules();
        $this->resetFields();
    }

    public function delete($id)
    {
        Module::find($id)->delete();
        $this->loadModules();
    }

    private function resetFields()
    {
        $this->moduleId = '';
        $this->name = '';
        $this->icon = '';
        $this->color = 'primary';
        $this->description = '';
        $this->order_index = 0;
        $this->editMode = false;
    }

    public function render()
    {
        return view('livewire.setup.module-setup');
    }
}
