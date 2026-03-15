<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\v1\Payments\Quota\QuotaListController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum', 'api'])->group(function () {
  Route::get('/', QuotaListController::class);
});



