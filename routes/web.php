<?php

use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\Investigation\PatientDataController;
use App\Http\Controllers\ModuleController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {

    Route::get('/', \App\Livewire\Auth\Login::class)->name('login');

});

Route::middleware('auth')->group(function () {

    Route::view('/home', 'home')->name('home');
    Route::view('/design-guide', 'design-guide')->name('design-guide');
    Route::post('/logout', Logout::class)->name('logout');

    // Patient admin CSV export (respects the same ?filter= as the dashboard)
    // NOTE: must be declared BEFORE the /modules/{module}/... catch-all.
    Route::get('/modules/patient-administration/export', [\App\Http\Controllers\PatientAdminController::class, 'exportCsv'])->name('patient-admin.export');

    // Display screen auto-refresh data (also before the module catch-all)
    Route::get('/modules/investigation/display-screen/data', [PatientDataController::class, 'displayScreenData']);

    // Algorithms & Analytics Guide PDF (auth'd, before the module catch-all)
    Route::get('/pdf/algorithm-guide', [\App\Http\Controllers\AlgorithmGuideController::class, 'download'])->name('pdf.algorithm-guide');

    // Module routes
    Route::prefix('modules')->name('module.')->group(function () {
        Route::get('/{module}/{submodule?}/{item?}', [\App\Http\Controllers\ModuleController::class, 'show'])->name('show');
    });

    // Investigation patient data routes (dummy data — replace with real DB queries later)
    Route::prefix('investigation/patient')->name('investigation.patient.')->group(function () {
        Route::get('/{labNo}/details',           [PatientDataController::class, 'details'])          ->name('details');
        Route::get('/{labNo}/sample-collection', [PatientDataController::class, 'sampleCollection']) ->name('sample-collection');
        Route::get('/{labNo}/findings-entry',    [PatientDataController::class, 'findingsEntry'])    ->name('findings-entry');
        Route::get('/{labNo}/verification',      [PatientDataController::class, 'verification'])     ->name('verification');
        Route::get('/{labNo}/dispatch',          [PatientDataController::class, 'dispatch'])         ->name('dispatch');
    }
        );
        // Billing print route
    Route::get('/billing/{labOrder}/print', [\App\Http\Controllers\BillingController::class, 'print'])->name('billing.print');

    // Lab report PDF (findings entered → printable report)
    Route::get('/modules/investigation/report/{labOrder}/pdf', [\App\Http\Controllers\Investigation\ReportController::class, 'pdf'])->name('investigation.report.pdf');

    // Patient admin CSV export (respects the same ?filter= as the dashboard)
    Route::get('/modules/patient-administration/export', [\App\Http\Controllers\PatientAdminController::class, 'exportCsv'])->name('patient-admin.export');

});

// Payment gateway callbacks are PUBLIC: the gateway redirects the customer's
// browser here after payment, and that browser is not logged into the LIS.
// Both handlers only verify server-side (or require the gateway's own
// transaction id) before marking an order paid — see BillingController.
Route::get('/billing/{labOrder}/payment/callback/{method}', [\App\Http\Controllers\BillingController::class, 'paymentCallback'])->name('billing.payment.callback');
Route::get('/billing/{labOrder}/payment/failure/{method}', [\App\Http\Controllers\BillingController::class, 'paymentFailure'])->name('billing.payment.failure');
