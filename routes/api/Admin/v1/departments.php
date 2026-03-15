<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Departments;


Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:departments.read')->get('/', Departments\IndexController::class)->name('index');
    Route::middleware('permission:departments.set_default|departments.activation')->patch('/active-default', Departments\PatchActiveDefaultController::class)->name('department-active-default');

});
