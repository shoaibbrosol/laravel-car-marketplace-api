<?php

declare(strict_types=1);

use App\Http\Controllers\Payment\v1\AuctionSheetDetail\JazzCashController\CreateOrderController as AuctionJazzCashController;
use Illuminate\Support\Facades\Route;

Route::prefix('auction-sheet-detail')->group(function (): void {
    Route::post('/jazz-cash', AuctionJazzCashController::class);
});
