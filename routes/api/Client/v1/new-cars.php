<?php

declare(strict_types=1);

use App\Http\Controllers\Client\v1\NewCars\FeaturedAttributesController;
use App\Http\Controllers\Client\v1\NewCars\FiltersController;
use App\Http\Controllers\Client\v1\NewCars\ActiveCountController;
use App\Http\Controllers\Client\v1\NewCars\MakesController;
use App\Http\Controllers\Client\v1\NewCars\MakeShowController;
use App\Http\Controllers\Client\v1\NewCars\ModelsController;
use App\Http\Controllers\Client\v1\NewCars\ModelShowController;
use App\Http\Controllers\Client\v1\NewCars\SearchController;
use App\Http\Controllers\Client\v1\NewCars\SubCategoriesController;
use App\Http\Controllers\Client\v1\NewCars\VariantFeaturedAttributesController;
use App\Http\Controllers\Client\v1\NewCars\VariantShowController;
use App\Http\Controllers\Client\v1\NewCars\VariantsController;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function (): void {
    Route::get('/filters', FiltersController::class);
    Route::get('/search', SearchController::class);
    // Active variants count
    Route::get('/active-count', ActiveCountController::class);
    // Variants listing by model_slug and optional year
    Route::get('/variants', VariantsController::class);

    Route::get('/makes', MakesController::class);
    Route::get('/models', ModelsController::class);
    Route::get('/sub-categories', SubCategoriesController::class);

    // Specific endpoints must come BEFORE catch-all slug routes
    // Featured attributes for a variant (by ID)
    Route::get('/variants/{variant:slug}/features', VariantFeaturedAttributesController::class);

    // Featured attributes (optionally filter by sub_category_id or sub_category_slug)
    Route::get('/featured-attributes', FeaturedAttributesController::class);

    Route::get('/{make_slug}/{model_slug}', ModelShowController::class);
    Route::get('/{make_slug}/{model_slug}/{variant_slug}', VariantShowController::class);
    Route::get('/{make_slug}', MakeShowController::class);
});
