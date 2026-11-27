<?php

use App\Http\Controllers\Reference\CategoryController;
use Illuminate\Support\Facades\Route;

Route::controller(CategoryController::class)
    ->prefix('category')->group(function () {
        Route::get('', 'list')->name('category.list');
    });
