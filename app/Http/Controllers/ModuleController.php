<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function show(Request $request, string $module, ?string $submodule = null, ?string $item = null)
    {
        $moduleConfig = \App\Models\Module::find($module);

        if (!$moduleConfig) {
            abort(404);
        }

        // Lab setup dictionary pages: /modules/investigation/lab-setup/<entity>
        if ($module === 'investigation' && $submodule === 'lab-setup' && $item) {
            \App\Services\LabSetupRegistry::get($item); // 404 for unknown entity

            return view('modules.investigation.lab-setup', [
                'module' => $module,
                'submodule' => $submodule,
                'item' => $item,
                'moduleConfig' => $moduleConfig,
            ]);
        }

        // Investigation → Report pages: /modules/investigation/report/<slug>
        if ($module === 'investigation' && $submodule === 'report' && $item) {
            return app(\App\Http\Controllers\Investigation\ReportController::class)->show($request, $item);
        }

        // Investigation → Wall-screen display: /modules/investigation/display-screen
        if ($module === 'investigation' && $submodule === 'display-screen') {
            return view('modules.investigation.display-screen', [
                'module' => $module,
                'submodule' => $submodule,
                'moduleConfig' => $moduleConfig,
                'queue' => app(\App\Http\Controllers\Investigation\PatientDataController::class)->displayScreenData(),
            ]);
        }

        // Specific view/data mapping
        if ($module === 'investigation') {
            $views = [
                'default'   => 'modules.investigation.dashboard',
                'pathology' => 'modules.investigation.pathology',
                'delta-analysis' => 'modules.investigation.delta-analysis',
                'analytics' => 'modules.investigation.analytics',
                'test-setup' => 'modules.settings.setup',
            ];
            $view = $views[$submodule ?? 'default'] ?? 'modules.investigation.dashboard';
            
            $data = ['module' => $module, 'submodule' => $submodule, 'moduleConfig' => $moduleConfig];
            
            $investigationController = app(\App\Http\Controllers\Investigation\PatientDataController::class);
            
            // Any submodule that resolves to the dashboard (incl. unknown
            // routes like 'display-screen') needs the dashboard's data.
            if ($view === 'modules.investigation.dashboard') {
                $data = array_merge($data, $investigationController->dashboardData($request->query('period', 'today')));
            } elseif ($submodule === 'pathology') {
                $data['patients'] = $investigationController->patientList();
            }

            if (in_array($submodule, ['test-setup', 'department-setup'])) {
                return view('modules.settings.setup', [
                    'module' => $module,
                    'submodule' => $submodule,
                    'moduleConfig' => $moduleConfig
                ]);
            }

            return view($view, $data);
        }

        if ($module === 'patient-administration') {
            if (!$submodule || $submodule === 'dashboard') {
                return app(\App\Http\Controllers\PatientAdminController::class)->dashboard($request);
            }
            if ($submodule === 'billing') {
                return view('modules.patient-administration.billing', [
                    'module' => $module,
                    'submodule' => $submodule,
                    'moduleConfig' => $moduleConfig,
                ]);
            }
            if (in_array($submodule, ['list', 'new', 'test-setup', 'department-setup'])) {
                return view('modules.patient-administration.manage', [
                    'module' => $module,
                    'submodule' => $submodule,
                    'moduleConfig' => $moduleConfig
                ]);
            }
        }

        if ($module === 'opd') {
            $views = [
                'default'   => 'modules.opd.dashboard',
                'appointments' => 'modules.opd.appointments',
                'follow-ups' => 'modules.opd.follow-ups',
                'followups' => 'modules.opd.follow-ups',
                'doctors'   => 'modules.opd.doctors',
            ];
            $view = $views[$submodule ?? 'default'] ?? 'modules.opd.dashboard';

            return view($view, [
                'module' => $module,
                'submodule' => $submodule,
                'moduleConfig' => $moduleConfig,
            ]);
        }

        if ($module === 'user-management') {
            if (!$submodule || $submodule === 'dashboard') {
                $activeUsers = \App\Models\User::where('is_active', true)->count();
                $totalUsers = \App\Models\User::count();
                $usersWithRole = \App\Models\User::whereHas('roles')->count();

                return view('modules.user-management.dashboard', [
                    'module' => $module,
                    'moduleConfig' => $moduleConfig,
                    'activeUsers' => $activeUsers,
                    'totalUsers' => $totalUsers,
                    'usersWithRole' => $usersWithRole,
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

        if ($module === 'settings') {
            if (!$submodule || $submodule === 'dashboard') {
                return view('modules.settings.dashboard', [
                    'module' => $module,
                    'submodule' => $submodule,
                    'moduleConfig' => $moduleConfig,
                ]);
            }
        }

        if ($module === 'billing') {
            return app(\App\Http\Controllers\BillingController::class)->dashboard($request);
        }

        if ($module === 'reports') {
            return app(\App\Http\Controllers\ReportsController::class)->dashboard($request);
        }

        $view = 'modules.generic-dashboard';

        return view($view, [
            'module' => $module,
            'submodule' => $submodule,
            'moduleConfig' => $moduleConfig
        ]);
    }
}
