<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LabOrderController;
use App\Http\Controllers\Api\PatientController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/token', [AuthController::class, 'token']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/revoke', [AuthController::class, 'revoke']);

    Route::get('/patients', [PatientController::class, 'index']);
    Route::get('/patients/{uhid}', [PatientController::class, 'show']);

    Route::post('/lab-orders', [LabOrderController::class, 'store']);
    Route::get('/lab-orders/{labNo}/results', [LabOrderController::class, 'results']);
});
