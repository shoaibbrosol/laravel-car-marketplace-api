<?php

use App\Http\Controllers\Admin\v1\Generic\SortOrderController;
use Illuminate\Support\Facades\Route;

Route::prefix('sort-order')->group(function () {
    Route::post('', SortOrderController::class);
});
