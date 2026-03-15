<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Models;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:models.create')->post('/', Models\StoreController::class)->name('store');
    Route::middleware('permission:models.read')->get('/', Models\IndexController::class)->name('index');
    Route::middleware('permission:models.read')->get('/{id}', Models\ShowController::class)->name('show');
    Route::middleware('permission:models.update')->put('/{model}', Models\UpdateController::class)->name('update');
    Route::middleware('permission:models.set_default|models.activation')->patch('/active-default', Models\PatchActiveDefaultController::class)->name('active-default');
    // Bulk operations
    Route::middleware('permission:models.soft_delete')->delete('/', Models\DeleteController::class)->name('delete');
    Route::middleware('permission:models.soft_restore')->patch('/restore', Models\RestoreController::class)->name('restore');
    Route::middleware('permission:models.force_delete')->delete('/force', Models\ForceDeleteController::class)->name('force-delete');
    Route::middleware('permission:models.update')->put('bulk/update', Models\BulkUpdateController::class)->name('bulk.update');
});
