<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')
    ->controller(AuthenticatedSessionController::class)
    ->group(function () {

        Route::get('/login', 'create')
            ->name('login');

        Route::post('/login', 'store')
            ->name('login.store');
    });

Route::middleware('auth')
    ->controller(AuthenticatedSessionController::class)
    ->group(function () {

        Route::post('/logout', 'destroy')
            ->name('logout');
    });
