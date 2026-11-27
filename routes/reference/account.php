<?php

use App\Http\Controllers\Reference\AccountController;
use Illuminate\Support\Facades\Route;

Route::controller(AccountController::class)
    ->prefix('account')->group(function () {
        Route::get('', 'list')->name('account.list');
    });
