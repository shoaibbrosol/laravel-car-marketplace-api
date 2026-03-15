<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Attributes;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:options.read')->get('/', Attributes\Values\IndexController::class)->name('index');
    Route::middleware('permission:options.read')->get('{attributeValue}', Attributes\Values\ShowController::class)->name('show');
    Route::middleware('permission:options.create')->post('/', Attributes\Values\StoreController::class)->name('store');
    Route::middleware('permission:options.update')->put('{attributeValue}', Attributes\Values\UpdateController::class)->name('update');

    // Bulk operations
    Route::middleware('permission:options.soft_delete')->delete('bulk/delete', Attributes\Values\BulkDeleteController::class)->name('bulk.delete');
    Route::middleware('permission:options.soft_restore')->delete('bulk/restore', Attributes\Values\BulkRestoreController::class)->name('bulk.restore');
    Route::middleware('permission:options.force_delete')->delete('bulk/force-delete', Attributes\Values\BulkForceDeleteController::class)->name('bulk.force_delete');
    Route::middleware('permission:options.update')->put('bulk/update', Attributes\Values\BulkUpdateController::class)->name('bulk.update');
    Route::middleware('permission:options.confirm_delete')->post('bulk/confirm-delete', Attributes\Values\ConfirmDeleteController::class)->name('bulk.confirm_delete');
});
