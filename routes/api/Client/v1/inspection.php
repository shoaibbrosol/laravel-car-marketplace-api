<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\v1\Inspection\storeController;
use App\Http\Controllers\Client\v1\Inspection\IndexController;
use App\Http\Controllers\Client\v1\Inspection\GetInspectionReportController;
use App\Http\Controllers\Client\v1\Inspection\IncompleteLeadController;
use App\Http\Controllers\Client\v1\Inspection\ViewFaultOnlyController;
use App\Http\Controllers\Client\v1\Inspection\GetIncompleteLeadController;

Route::middleware(['auth:sanctum', 'api'])->group(function (): void {
    Route::post('/incomplete-lead', IncompleteLeadController::class);
    Route::post('/update-lead/{id}', storeController::class);
    Route::get('/leads/{user_id}', IndexController::class);
    Route::get('/get-incomplete-lead/{lead_uu_id}', GetIncompleteLeadController::class);
});
Route::get('/get-inspection-report/{lead_uu_id}', GetInspectionReportController::class);
Route::get('/view-fault-only/{lead_uu_id}', ViewFaultOnlyController::class);

