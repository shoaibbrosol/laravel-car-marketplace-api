<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\v1\Payments\Auctions\{
    AuctionDetailController,
    AuctionOrdersController,
    ChangeOrderStatusController,
    ChangePaymentStatusController,
    SendAuctionMailController,
};
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum', 'api'])->group(function () {
   Route::middleware('permission:auction_payments.read')->get('/list', AuctionOrdersController::class);
   Route::middleware('permission:auction_payments.read')->get('/detail', AuctionDetailController::class);
   Route::middleware('permission:auction_payments.change_payment_status')->post('/change-payment-status', ChangePaymentStatusController::class);
   Route::middleware('permission:auction_payments.change_order_status')->post('/change-order-status', ChangeOrderStatusController::class);
   Route::middleware('permission:auction_payments.send_mail')->post('/send-auction-sheet', SendAuctionMailController::class);
});



