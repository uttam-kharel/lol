<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function show(Request $request, string $module, ?string $submodule = null)
    {
        $moduleConfig = \App\Models\Module::find($module);

        if (!$moduleConfig) {
            abort(404);
        }

        // Specific view/data mapping
        if ($module === 'investigation') {
            $views = [
                'default'   => 'modules.investigation.dashboard',
                'pathology' => 'modules.investigation.pathology'
            ];
            $view = $views[$submodule ?? 'default'] ?? 'modules.investigation.dashboard';
            
            $data = ['module' => $module, 'submodule' => $submodule, 'moduleConfig' => $moduleConfig];
            
            $investigationController = app(\App\Http\Controllers\Investigation\PatientDataController::class);
            
            if (!$submodule || $submodule === 'default') {
                $data = array_merge($data, $investigationController->dashboardData());
            } elseif ($submodule === 'pathology') {
                $data['patients'] = $investigationController->patientList();
            }

            return view($view, $data);
        }

        if (in_array($submodule, ['module-setup', 'user-setup', 'test-setup', 'role-setup'])) {
            return view('modules.settings.setup', [
                'module' => $module,
                'submodule' => $submodule,
                'moduleConfig' => $moduleConfig
            ]);
        }

        if ($module === 'patient-administration') {
            if (!$submodule || $submodule === 'dashboard') {
                return app(\App\Http\Controllers\PatientAdminController::class)->dashboard($request);
            }
            if (in_array($submodule, ['list', 'new', 'test-setup', 'department-setup'])) {
                return view('modules.patient-administration.manage', [
                    'module' => $module,
                    'submodule' => $submodule,
                    'moduleConfig' => $moduleConfig
                ]);
            }
        }

        if ($module === 'user-management') {
            if (!$submodule || $submodule === 'dashboard') {
                return view('modules.user-management.dashboard', [
                    'module' => $module,
                    'moduleConfig' => $moduleConfig
                ]);
            }
            if (in_array($submodule, ['user-setup', 'setup', 'role-setup'])) {
                return view('modules.user-management.setup', [
                    'module' => $module,
                    'submodule' => $submodule,
                    'moduleConfig' => $moduleConfig
                ]);
            }
        }

        $view = 'modules.generic-dashboard';

        return view($view, [
            'module' => $module,
            'submodule' => $submodule,
            'moduleConfig' => $moduleConfig
        ]);
    }
}
