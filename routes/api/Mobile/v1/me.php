<?php

declare(strict_types=1);

use App\Http\Controllers\Client\v1\Me\AdsBulkToggleController as ClientAdsBulkToggleController;
use App\Http\Controllers\Client\v1\Me\AdsDeleteController as ClientAdsDeleteController;
use App\Http\Controllers\Client\v1\Me\AdsIndexController as ClientAdsIndexController;
use App\Http\Controllers\Mobile\v1\Me\AdsCountController;
use App\Http\Controllers\Mobile\v1\Me\AuctionSheetsIndexController;
use App\Http\Controllers\Mobile\v1\Me\InspectionsIndexController;
use App\Http\Controllers\Mobile\v1\Me\StatsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function (): void {
    Route::get('/stats', StatsController::class);
    Route::get('/ads/count', AdsCountController::class);
    Route::get('/ads', ClientAdsIndexController::class);
    Route::get('/auction-sheets', AuctionSheetsIndexController::class);
    Route::get('/inspections', InspectionsIndexController::class);
    Route::post('/ads/bulk-toggle', ClientAdsBulkToggleController::class);
    Route::delete('/ads/{id}', ClientAdsDeleteController::class);
});
