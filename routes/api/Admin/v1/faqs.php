<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Faqs;

Route::middleware('auth:sanctum', 'api')->group(function (): void {
    Route::post('/', Faqs\StoreController::class)->name('store');
    Route::get('/', Faqs\IndexController::class)->name('index');
    Route::get('/{faq}', Faqs\ShowController::class)->name('show');
    Route::patch('/{faq}', Faqs\UpdateController::class)->name('update');
    Route::delete('/{faq}', Faqs\DestroyController::class)->name('destroy');
    Route::patch('/active', Faqs\PatchActiveController::class)->name('active');
});
