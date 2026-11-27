<?php

use App\Http\Controllers\Reference\UnitController;
use Illuminate\Support\Facades\Route;

Route::controller(UnitController::class)
    ->prefix('unit')->group(function () {
        Route::get('', 'list')->name('unit.list');
    });
