<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Roles\{
    IndexController,
    RoleShowController,
    StoreController,
    UpdateController,
    DeleteController,
    RestoreRoleController,
    PatchActiveDefaultController,
    ForceDeleteController
};

Route::middleware(['auth:sanctum', 'api'])->group(function () {
    Route::middleware('permission:roles.read')->get('/', IndexController::class); // List all roles
    Route::middleware('permission:roles.read')->get('/{role}', RoleShowController::class)->name('show'); 
    Route::middleware('permission:roles.create')->post('/', StoreController::class);
    Route::middleware('permission:roles.update')->put('/{role}', UpdateController::class);
    Route::middleware('permission:roles.soft_delete')->delete('/', DeleteController::class);
    Route::middleware('permission:roles.force_delete')->delete('/force', ForceDeleteController::class)->name('force-delete');
    Route::middleware('permission:roles.soft_restore')->post('/restore', RestoreRoleController::class);
    Route::middleware('permission:roles.set_default|roles.activation')->patch('/active-default', PatchActiveDefaultController::class)->name('active-default');
});



