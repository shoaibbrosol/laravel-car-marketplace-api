<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Users\{
    IndexController,
    UserShowController,
    UpdateUserController,
    DeleteUserController,
    RestoreUserController,
    PatchActiveDefaultController,
    ForceDeleteController,
    GetAllUsersController,
    GetDealersController,
    SaleAgentListController
};

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::get('/sale-agents', SaleAgentListController::class)->name('sale-agents.list');
    Route::middleware('permission:users.read')->get('/', IndexController::class);
    Route::middleware('permission:users.read')->get('/all', GetAllUsersController::class);
    Route::middleware('permission:users.sale-agent')->get('/dealers/get', GetDealersController::class)->name('dealers.list');
    Route::middleware('permission:users.read')->get('/{user}', UserShowController::class)->name('show');
    Route::middleware('permission:users.update')->put('/{user}', UpdateUserController::class);
    Route::middleware('permission:users.create')->post('/create', UpdateUserController::class);
    Route::middleware('permission:users.soft_delete')->delete('/delete', DeleteUserController::class);
    Route::middleware('permission:users.force_delete')->delete('/force', ForceDeleteController::class)->name('force-delete');
    Route::middleware('permission:users.soft_restore')->post('/restore', RestoreUserController::class);
    Route::middleware('permission:users.set_default|users.activation')->patch('/active-default', PatchActiveDefaultController::class)->name('active-default');
    });
