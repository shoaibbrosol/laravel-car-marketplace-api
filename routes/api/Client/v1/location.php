<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\v1\Location\CountriesController;
use App\Http\Controllers\Client\v1\Location\ProvincesController;
use App\Http\Controllers\Client\v1\Location\CitiesController;
use App\Http\Controllers\Client\v1\Location\AreasController;

Route::get('countries', CountriesController::class);
Route::get('provinces', ProvincesController::class);
Route::get('cities', CitiesController::class);
Route::get('areas', AreasController::class);
