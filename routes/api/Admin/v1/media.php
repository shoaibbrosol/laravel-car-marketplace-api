<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Media\{
    StoreController,
    DeleteMediaController,
    SortController,
    GetMediaController,
    Uploads3ImageController
};

Route::middleware(['auth:sanctum', 'api'])->group(function () {
    Route::post('/', StoreController::class);
    Route::post('/get', GetMediaController::class);
    Route::post('delete', DeleteMediaController::class);
    Route::post('sort', SortController::class);
    Route::post('s3-upload', Uploads3ImageController::class);
});



