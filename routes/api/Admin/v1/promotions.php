<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Promotions\{
    IndexController,
    PromotionShowController,
    StorePromotionController,
    UpdatePromotionController,
    DeletePromotionController,
    RestorePromotionController,
    UpdatePromotionStatusController,
};

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:promotions.read')->get('/', IndexController::class);
    Route::middleware('permission:promotions.read')->get('/{promotion}', PromotionShowController::class)->name('promotions.show');
    Route::middleware('permission:promotions.create')->post('/', StorePromotionController::class);
    Route::middleware('permission:promotions.update')->put('/{promotion}', UpdatePromotionController::class);
    Route::middleware('permission:promotions.soft_delete')->delete('/{promotion}', DeletePromotionController::class);
    Route::middleware('permission:promotions.restore')->post('/restore/{promotion}', RestorePromotionController::class);
    Route::middleware('permission:promotions.update_status')->patch('/{promotion}/status', UpdatePromotionStatusController::class)->name('promotions.update-status');
});
