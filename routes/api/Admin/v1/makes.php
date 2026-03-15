<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Makes;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:makes.read')->get('/', Makes\IndexController::class)->name('index');
    Route::middleware('permission:makes.create')->post('/', Makes\StoreController::class)->name('store');
    Route::middleware('permission:makes.read')->get('/{make}', Makes\ShowController::class)->name('show');
    Route::middleware('permission:makes.update')->put('/{make}', Makes\UpdateController::class)->name('update');
    Route::middleware('permission:makes.set_default|makes.activation')->patch('/active-default', Makes\PatchActiveDefaultController::class)->name('active-default');
    // Bulk operations
    Route::middleware('permission:makes.soft_delete')->delete('/', Makes\DeleteController::class)->name('delete');
    Route::middleware('permission:makes.soft_restore')->patch('/restore', Makes\RestoreController::class)->name('restore');
    Route::middleware('permission:makes.force_delete')->delete('/force', Makes\ForceDeleteController::class)->name('force-delete');
});
