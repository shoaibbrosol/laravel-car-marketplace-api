<?php

declare(strict_types=1);

use App\Http\Controllers\Client\v1\Auction\AuctionReportController;
use App\Http\Controllers\Mobile\v1\Auction\McbPaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ActivityLogController;

Route::get('/', fn() => view('welcome'));

Route::get('/auction-sheet-pdf/{chassis_no}/{auction_id}', AuctionReportController::class)->name('download-auction-report');

Route::get('/mobile/mcb/payment', McbPaymentController::class)->name('mcb-payment-endpoint');
Route::get('/mobile/payment-success', function () {
    return view('payments.success');
})->name('mcb-payment-endpoint.success');


//Route::middleware(['can:view-activity-logs'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('admin.activity.index');
    //Route::get('activity-logs/export', [ActivityLogController::class, 'exportCsv'])->name('activity.export');
    Route::get('activity-logs/{activity}', [ActivityLogController::class, 'show'])->name('admin.activity.show');
//});
