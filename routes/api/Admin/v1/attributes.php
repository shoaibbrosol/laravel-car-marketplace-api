<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Attributes;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:attributes.read')->get('/', Attributes\IndexController::class)->name('index');
    Route::middleware('permission:attributes.create')->post('/', Attributes\StoreController::class)->name('store');
    Route::middleware('permission:attributes.update')->patch('/', Attributes\BulkUpdateController::class)->name('bulk-update');
    Route::middleware('permission:attributes.update')->patch('flags', Attributes\UpdateFlagsController::class)->name('update-flags');
    Route::middleware('permission:attributes.read')->get('{attribute}', Attributes\ShowController::class)->name('show');
    Route::middleware('permission:attributes.update')->put('{attribute}', Attributes\UpdateController::class)->name('update');
    Route::middleware('permission:attributes.set_default|attributes.activation')->patch('/active-default', Attributes\PatchActiveDefaultController::class);
    Route::middleware('permission:attributes.update')->patch('{attribute}/flags', Attributes\UpdateFlagsController::class)->name('update-flags');
    Route::middleware('permission:attributes.read')->get('{attribute}/delete-confirmation', Attributes\DeleteConfirmationController::class)->name('delete-confirmation');
    Route::middleware('permission:attributes.soft_delete')->delete('/', Attributes\DeleteController::class)->name('delete');
    // Bulk restore and force delete
    Route::middleware('permission:attributes.soft_restore')->patch('/restore', Attributes\RestoreController::class)->name('restore');
    Route::middleware('permission:attributes.force_delete')->delete('/force', Attributes\ForceDeleteController::class)->name('force-delete');
});
