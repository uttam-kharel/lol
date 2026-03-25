<?php

namespace App\Livewire\Navigation;

use Livewire\Component;
use App\Services\ModuleNavigationProvider;
use Illuminate\Support\Facades\Route;

class Sidebar extends Component
{
    public $moduleName = '';
    public $moduleTitle = '';
    public $moduleIcon = '';
    public $sidebarExpanded = false;
    public $navItems = [];

    public function mount()
    {
        $this->loadModuleData();
    }

    public function loadModuleData()
    {
        $module = request()->route('module') ?? 'investigation';
        $submodule = request()->route('submodule');
        
        $moduleConfig = \App\Models\Module::with(['navigationItems' => function($q) {
            $q->whereNull('parent_id')->orderBy('order_index');
        }, 'navigationItems.children'])->find($module);

        if ($moduleConfig) {
            $this->moduleName = $module;
            $this->moduleTitle = $moduleConfig->name;
            $this->moduleIcon = $moduleConfig->icon;

            $this->navItems = $moduleConfig->navigationItems->map(function($item) use ($submodule, $module) {
                // Determine if item is active
                $isActive = false;
                if ($submodule) {
                    $isActive = str_contains($item->href, $submodule);
                } elseif ($item->href === '/modules/' . $module) {
                    $isActive = true;
                }

                $mapped = [
                    'label' => $item->label,
                    'href' => $item->href,
                    'icon' => $item->icon,
                    'active' => $isActive,
                ];

                if ($item->children->count() > 0) {
                    $mapped['submenu'] = $item->children->map(function($child) {
                        return [
                            'label' => $child->label,
                            'href' => $child->href,
                            'active' => false
                        ];
                    })->toArray();
                }

                return $mapped;
            })->toArray();
        } else {
            // Fallback
            $this->moduleName = 'investigation';
            $this->moduleTitle = 'Investigation';
            $this->moduleIcon = 'M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z';
            $this->navItems = [];
        }
    }

    public function render()
    {
        return view('livewire.navigation.sidebar');
    }
}
