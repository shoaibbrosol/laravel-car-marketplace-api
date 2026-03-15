<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\SubCategories;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:sub_categories.create')->post('/', SubCategories\StoreController::class)->name('store');
    Route::middleware('permission:sub_categories.read')->get('/', SubCategories\IndexController::class)->name('index');
    Route::middleware('permission:sub_categories.read')->get('/{sub_category}', SubCategories\ShowController::class)->name('show');
    Route::middleware('permission:sub_categories.update')->put('/{sub_category}', SubCategories\UpdateController::class)->name('update');
    Route::middleware('permission:sub_categories.force_delete')->delete('/force', SubCategories\ForceDeleteController::class)->name('force-delete');
    Route::middleware('permission:sub_categories.soft_delete')->delete('{sub_category}', SubCategories\DeleteController::class)->name('delete');
    Route::middleware('permission:sub_categories.soft_restore')->post('/restore', SubCategories\RestoreController::class)->name('restore');
    Route::middleware('permission:sub_categories.set_default|sub_categories.activation')->patch('/active-default', SubCategories\PatchActiveDefaultController::class)->name('active-default');
    // Force delete (permanent)
});
