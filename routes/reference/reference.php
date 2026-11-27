<?php

use App\Http\Controllers\Reference\ReferenceController;
use Illuminate\Support\Facades\Route;

Route::controller(ReferenceController::class)
    ->group(function () {
        Route::get('', 'listItem')->name('list-item');
    });
