<?php

use App\Http\Controllers\VillaManager\NearestHospitalController;
use Illuminate\Support\Facades\Route;

Route::controller(NearestHospitalController::class)
    ->as('nearest-hospital.')
    ->prefix('nearest-hospital')->group(function () {
        Route::get('', 'index')->name('index');
        Route::post('/crup', 'crup')->name('crup');
    });
