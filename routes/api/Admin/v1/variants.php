<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Variants;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:variants.create')->post('/', Variants\StoreController::class)->name('store');

    Route::middleware('permission:variants.read')->get('/', Variants\IndexController::class)->name('index');

    Route::middleware('permission:variants.update')->patch('/', Variants\BulkUpdateController::class)->name('bulk.update');

    Route::middleware('permission:variants.update')->put('/{variant}', Variants\UpdateController::class)->name('update');

    Route::middleware('permission:variants.read')->get('/{variant}', Variants\ShowController::class)->name('show');

    Route::middleware('permission:variants.read')->get('/{variant}/attributes', Variants\Attributes\IndexController::class)->name('attributes.index');
    Route::middleware('permission:variants.update')->patch('/{variant}/attributes', Variants\Attributes\PatchController::class)->name('attributes.patch');
    
    // Bulk deletes
    Route::middleware('permission:variants.soft_delete')->delete('/', Variants\BulkDeleteController::class)->name('bulk.delete');
    Route::middleware('permission:variants.force_delete')->delete('/force', Variants\BulkForceDeleteController::class)->name('bulk.force_delete');
    // Bulk restore
    Route::middleware('permission:variants.soft_restore')->patch('/restore', Variants\BulkRestoreController::class)->name('bulk.restore');
    Route::middleware('permission:variants.force_restore')->patch('/force/restore', Variants\ForceRestoreController::class)->name('bulk.force_restore');

});

