<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\v1\Payments\Quota\{
    QuotaHistoryDetailController,
    QuotaHistoryListController,
    QuotaListController,
    StoreController
};
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'api'])->group(function () {
    Route::post('/store', StoreController::class);
    Route::get('/', QuotaListController::class);
    Route::get('/history', QuotaHistoryListController::class);
    Route::get('/history/details', QuotaHistoryDetailController::class);
});
