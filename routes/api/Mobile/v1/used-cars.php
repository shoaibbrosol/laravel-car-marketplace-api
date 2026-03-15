<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mobile\v1\UsedCars\FiltersController;
use App\Http\Controllers\Mobile\v1\UsedCars\DescriptionTipsController;
use App\Http\Controllers\Mobile\v1\UsedCars\SearchController;
use App\Http\Controllers\Mobile\v1\UsedCars\ShowController;
use App\Http\Controllers\Mobile\v1\UsedCars\StoreOrUpdateController;
use App\Http\Controllers\Mobile\v1\UsedCars\PostUsedCarInfoController;
use App\Http\Controllers\Client\v1\UsedCars\PostImagesController as ClientPostImagesController;

Route::middleware('api')->group(function () {
    Route::get('/filters', FiltersController::class);
    Route::get('/description-tips', DescriptionTipsController::class);
    Route::get('/post-used-car-info', PostUsedCarInfoController::class);
    Route::get('/search', SearchController::class);
    Route::get('/{slugWithRef}/images', ClientPostImagesController::class);
    Route::get('/{slugOrId}', ShowController::class);
});

// Protected routes - require authentication
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/posts', StoreOrUpdateController::class);
});
