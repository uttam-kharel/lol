<?php

use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;
use App\Http\Controllers\Investigation\PatientDataController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {

    Route::get('/', \App\Livewire\Auth\Login::class)->name('login');

});

Route::middleware('auth')->group(function () {

    Route::view('/home', 'home')->name('home');
    Route::post('/logout', Logout::class)->name('logout');

    // Module routes
    Route::prefix('modules')->name('module.')->group(function () {
        Route::get('/{module}/{submodule?}', [\App\Http\Controllers\ModuleController::class, 'show'])->name('show');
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
});
