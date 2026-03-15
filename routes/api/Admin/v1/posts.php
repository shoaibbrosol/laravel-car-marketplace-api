<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Posts;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:ads_management.read')->get('/kpis', Posts\KpiController::class)->name('kpis');
    Route::middleware('permission:ads_management.update')->post('/bulk', Posts\BulkActionController::class)->name('bulk');
    Route::middleware('permission:ads_management.read')->get('/', Posts\IndexController::class)->name('index');
    Route::middleware('permission:ads_management.create')->post('/', Posts\StoreController::class)->name('store');
    Route::middleware('permission:ads_management.read')->get('/{post}', Posts\ShowController::class)->name('show');
    Route::middleware('permission:ads_management.update')->put('/{post}', Posts\UpdateController::class)->name('update');
    Route::middleware('permission:ads_management.update_status')->patch('/{post}/status', Posts\StatusUpdateController::class)->name('status-update');
    Route::middleware('permission:ads_management.force_delete')->delete('/force', Posts\ForceDeleteController::class)->name('force-delete');
    Route::middleware('permission:ads_management.soft_delete')->delete('{post}', Posts\DeleteController::class)->name('delete');
    Route::middleware('permission:ads_management.soft_restore')->post('/restore', Posts\RestoreController::class)->name('restore');
    Route::middleware('permission:ads_management.set_default')->patch('/active-default', Posts\PatchActiveDefaultController::class)->name('active-default');
});
