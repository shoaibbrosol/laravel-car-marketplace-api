<?php

declare(strict_types=1);

use App\Http\Controllers\Mobile\v1\Auction\{
    AuctionPaymentController,
    GetChassisListController,
    GetChassisDetailController,
    StoreAuctionController,
    UpdatePaymentController
};
use App\Http\Controllers\Payment\v1\GetAlfalahTokenController;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    Route::post('/', GetChassisListController::class);
    Route::post('/detail', GetChassisDetailController::class);
    Route::post('/store', StoreAuctionController::class);
    Route::post('/payment', AuctionPaymentController::class);
    Route::post('/payment/card-payment', GetAlfalahTokenController::class);
    Route::post('/payment/update-payment', UpdatePaymentController::class);
});
