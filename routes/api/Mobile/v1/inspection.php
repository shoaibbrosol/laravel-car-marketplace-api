<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mobile\v1\Inspection\StoreController;
use App\Http\Controllers\Mobile\v1\Inspection\IndexController;
use App\Http\Controllers\Mobile\v1\Inspection\GetGroupsController;
use App\Http\Controllers\Mobile\v1\Inspection\GetSubGroupsController;
use App\Http\Controllers\Mobile\v1\Inspection\StoreReportController;
use App\Http\Controllers\Mobile\v1\Inspection\DeleteReportMediaController;
use App\Http\Controllers\Mobile\v1\Inspection\GetReportByLeadAndSetionsController;
use App\Http\Controllers\Mobile\v1\Inspection\GetGroupsDetailController;
use App\Http\Controllers\Mobile\v1\Inspection\GetInspectorReportController;
use App\Http\Controllers\Mobile\v1\Inspection\ScoreCalculationController;
use App\Http\Controllers\Mobile\v1\Inspection\IncompleteLeadController;
use App\Http\Controllers\Mobile\v1\Inspection\LeadCommentsController;
use App\Http\Controllers\Mobile\v1\Inspection\UpdateStatusController;
use App\Http\Controllers\Mobile\v1\Inspection\GetIncompleteLeadController;
use App\Http\Controllers\Mobile\v1\Inspection\GetUserLeadController;

Route::middleware(['auth:sanctum', 'api'])->group(function (): void {
    Route::post('/incomplete-lead', IncompleteLeadController::class);
    Route::post('/update-lead/{id}', StoreController::class);
    Route::get('/leads/{inspector_id}', IndexController::class);
    Route::get('/get-groups', GetGroupsController::class);
    Route::get('/sub-groups/{group_id}', GetSubGroupsController::class);
    Route::post('/store-report/{lead_id}', StoreReportController::class);
    Route::delete('/delete-media/{media_id}', DeleteReportMediaController::class);
    Route::post('/get-report-sub-groups/{lead_id}', GetReportByLeadAndSetionsController::class);
    Route::get('/get-groups-details',GetGroupsDetailController::class);
    Route::get('/get-inspector-report/{lead_id}', GetInspectorReportController::class);
    Route::get('/report-score-calculaton/{lead_id}', ScoreCalculationController::class);
    Route::post('/lead-comments/{id}', LeadCommentsController::class);
    Route::post('/update-status/{lead_id}', UpdateStatusController::class);
    Route::get('/get-incomplete-lead/{lead_uu_id}', GetIncompleteLeadController::class);
    Route::get('/user-leads/{user_id}', GetUserLeadController::class);
});
