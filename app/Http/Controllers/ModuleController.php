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

        if ($module === 'billing') {
            $labOrders = \App\Models\LabOrder::with(['patient', 'samples.test'])
                ->orderBy('created_at', 'desc')
                ->get();

            $totalOrders = $labOrders->count();
            $totalAmount = $labOrders->sum(function ($o) {
                return $o->samples->sum(fn($s) => $s->test->default_price ?? 0);
            });
            $pendingCount = $labOrders->filter(fn($o) => $o->samples->every(fn($s) => $s->status === 'Pending'))->count();
            $dispatchedCount = $labOrders->filter(fn($o) => $o->dispatches->count() > 0)->count();

            $data = [
                'module' => $module,
                'submodule' => $submodule,
                'moduleConfig' => $moduleConfig,
                'labOrders' => $labOrders,
                'totalOrders' => $totalOrders,
                'totalAmount' => $totalAmount,
                'pendingCount' => $pendingCount,
                'dispatchedCount' => $dispatchedCount,
            ];

            if (!$submodule || $submodule === 'dashboard' || $submodule === 'invoices') {
                return view('modules.billing.invoices', $data);
            }

            return view('modules.billing.invoices', $data);
        }

        if ($module === 'reports') {
            $dispatchedOrders = \App\Models\LabOrder::with(['patient', 'samples.test', 'dispatches.dispatchedBy'])
                ->orderBy('created_at', 'desc')
                ->get();

            return view('modules.reports.dashboard', [
                'module' => $module,
                'submodule' => $submodule,
                'moduleConfig' => $moduleConfig,
                'dispatchedOrders' => $dispatchedOrders,
            ]);
        }

        if ($module === 'settings') {
            if (in_array($submodule, ['module-setup', 'user-setup', 'test-setup', 'role-setup'])) {
                return view('modules.settings.setup', [
                    'module' => $module,
                    'submodule' => $submodule,
                    'moduleConfig' => $moduleConfig
                ]);
            }

            $moduleCount = \App\Models\Module::count();
            $userCount = \App\Models\User::count();
            $patientCount = \App\Models\Patient::count();
            $labOrderCount = \App\Models\LabOrder::count();
            $sampleCount = \App\Models\Sample::count();
            $allModules = \App\Models\Module::orderBy('order_index')->get();

            return view('modules.settings.dashboard', [
                'module' => $module,
                'submodule' => $submodule,
                'moduleConfig' => $moduleConfig,
                'moduleCount' => $moduleCount,
                'userCount' => $userCount,
                'patientCount' => $patientCount,
                'labOrderCount' => $labOrderCount,
                'sampleCount' => $sampleCount,
                'allModules' => $allModules,
                'phpVersion' => PHP_VERSION,
                'laravelVersion' => app()->version(),
                'appEnv' => app()->environment(),
                'appDebug' => config('app.debug'),
                'dbConnection' => config('database.default'),
                'appName' => config('app.name'),
                'appVersion' => config('app.version', '1.0'),
            ]);
        }

        $view = 'modules.generic-dashboard';

        return view($view, [
            'module' => $module,
            'submodule' => $submodule,
            'moduleConfig' => $moduleConfig
        ]);
    }
}
