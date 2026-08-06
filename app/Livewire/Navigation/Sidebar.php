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
            $this->moduleIcon = \App\Support\Icons::safePathData($moduleConfig->icon);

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
                    'icon' => \App\Support\Icons::safePathData($item->icon),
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
            $this->moduleIcon = \App\Support\Icons::paths('activity');
            $this->navItems = [];
        }
    }

    public function render()
    {
        return view('livewire.navigation.sidebar');
    }
}
