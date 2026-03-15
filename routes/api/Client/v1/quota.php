<?php

declare(strict_types=1);

use App\Http\Controllers\Client\v1\Quota\GetQuotaDetailController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api'])->group(function () {
    Route::get('/get-quota-details', GetQuotaDetailController::class);
});