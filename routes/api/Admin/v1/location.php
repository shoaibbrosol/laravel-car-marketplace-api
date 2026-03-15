<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Location\CountriesController;
use App\Http\Controllers\Admin\v1\Location\ProvincesController;
use App\Http\Controllers\Admin\v1\Location\CitiesController;
use App\Http\Controllers\Admin\v1\Location\AreasController;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::get('countries', CountriesController::class)->name('countries.index');
    Route::get('provinces', ProvincesController::class)->name('provinces.index');
    Route::get('cities', CitiesController::class)->name('cities.index');
    Route::get('areas', AreasController::class)->name('areas.index');
});
