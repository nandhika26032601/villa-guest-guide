<?php

use App\Http\Controllers\Reference\CountryController;
use Illuminate\Support\Facades\Route;

Route::controller(CountryController::class)
    ->prefix('reference')->group(function () {
        Route::get('', 'list')->name('country.list');
    });
