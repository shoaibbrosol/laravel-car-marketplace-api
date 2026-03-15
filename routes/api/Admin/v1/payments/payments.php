<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\v1\Payment\{
    GetOrderDetailController, 
    PaymentController,
    UpdatePaymentController
};
use Illuminate\Support\Facades\Route;

Route::middleware('permission:quota_payments.read')->post('/', PaymentController::class);
Route::middleware('permission:quota_payments.read')->post('/get-order-details', GetOrderDetailController::class);
Route::middleware('permission:quota_payments.update_payment')->post('/update-payment', UpdatePaymentController::class);
