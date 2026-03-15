<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Permissions\{
    IndexController,
    ShowController,
    StoreController,
    UpdateController,
    DeleteController,
    RestoreController,
    PermissionModulesController,
    PermissionSubModulesController,
    PermissionByGroupedController,
    PatchActiveDefaultController,
    ForceDeleteController
};

Route::middleware(['auth:sanctum', 'api'])->group(function () {
    Route::middleware('permission:permissions.read')->get('/', IndexController::class); // List all permissions
    Route::middleware('permission:permissions.read')->get('/{permission}', ShowController::class)->whereNumber('permission')->name('show'); 
    Route::middleware('permission:permissions.create')->post('/', StoreController::class);
    Route::middleware('permission:permissions.update')->post('/{permission}', UpdateController::class);
    Route::middleware('permission:permissions.soft_delete')->delete('/', DeleteController::class);
    Route::middleware('permission:permissions.force_delete')->delete('/force', ForceDeleteController::class)->name('force-delete');
    Route::middleware('permission:permissions.soft_restore')->put('/restore', RestoreController::class)->name('permissions.restore');
    Route::middleware('permission:permissions.read')->get('/modules', PermissionModulesController::class)->name('modules'); // List distinct module names
    Route::middleware('permission:permissions.read')->get('/sub_modules', PermissionSubModulesController::class)->name('sub_modules'); // List distinct module names
    Route::middleware('permission:permissions.read')->get('/grouped', PermissionByGroupedController::class)->name('permissions.grouped'); // List group by modules
    Route::middleware('permission:permissions.set_default|permissions.activation')->patch('/active-default', PatchActiveDefaultController::class)->name('active-default');
});

