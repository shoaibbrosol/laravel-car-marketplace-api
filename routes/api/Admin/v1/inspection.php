<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Inspection\IndexController;
use App\Http\Controllers\Admin\v1\Inspection\InspectorListController;
use App\Http\Controllers\Admin\v1\Inspection\AssignInspectorController;
use App\Http\Controllers\Admin\v1\Inspection\UpdateStatusController;

Route::middleware(['auth:sanctum', 'api'])->group(function (): void {
Route::get('/leads', IndexController::class);
Route::get('/inspector-list', InspectorListController::class);
Route::post('/assign-inspector/{lead_id}', AssignInspectorController::class);
Route::post('/update-status/{lead_id}', UpdateStatusController::class);

});
