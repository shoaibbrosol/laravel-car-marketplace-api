<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\v1\UsedCars\AdDetailController;
use App\Http\Controllers\Client\v1\UsedCars\FiltersController;
use App\Http\Controllers\Client\v1\UsedCars\PostUsedCarInfoController;
use App\Http\Controllers\Client\v1\UsedCars\SearchController;
use App\Http\Controllers\Client\v1\UsedCars\ShowController;
use App\Http\Controllers\Client\v1\UsedCars\SimilarAdsController;
use App\Http\Controllers\Client\v1\UsedCars\DescriptionTipsController;
use App\Http\Controllers\Client\v1\UsedCars\StoreOrUpdateController;
use App\Http\Controllers\Client\v1\UsedCars\ActiveCountController;
use App\Http\Controllers\Client\v1\UsedCars\PostImagesController;
use App\Http\Controllers\Client\v1\UsedCars\QuickSearchController;

Route::middleware('api')->group(function () {
    Route::get('/filters', FiltersController::class);
    Route::get('/quick-search', QuickSearchController::class);
    Route::get('/description-tips', DescriptionTipsController::class);
    Route::get('/post-used-car-info', PostUsedCarInfoController::class);
    Route::get('/search', SearchController::class);
    Route::get('/active-count', ActiveCountController::class);
    Route::get('/{slugWithRef}', AdDetailController::class);
    Route::get('/{slugWithRef}/images', PostImagesController::class);
    Route::get('/{slugWithRef}/similar', SimilarAdsController::class);
    Route::get('/legacy/{slugOrId}', ShowController::class);
});

// Protected routes - require authentication
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/posts', StoreOrUpdateController::class);
});
