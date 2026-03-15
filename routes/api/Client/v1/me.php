<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\v1\Me\StatsController;
use App\Http\Controllers\Client\v1\Me\AdsCountController;
use App\Http\Controllers\Client\v1\Me\AdsIndexController;
use App\Http\Controllers\Client\v1\Me\AdsBulkToggleController;
use App\Http\Controllers\Client\v1\Me\AdsDeleteController;
use App\Http\Controllers\Client\v1\Me\AuctionSheetsIndexController;
use App\Http\Controllers\Client\v1\Me\InspectionsIndexController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/stats', StatsController::class);
    Route::get('/ads', AdsIndexController::class);
    Route::get('/ads/count', AdsCountController::class);
    Route::post('/ads/bulk-toggle', AdsBulkToggleController::class);
    Route::delete('/ads/{id}', AdsDeleteController::class);
    Route::get('/auction-sheets', AuctionSheetsIndexController::class);
    Route::get('/inspections', InspectionsIndexController::class);
});
