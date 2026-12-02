<?php

use App\Helpers\UserManagement\PermissionHelper;
use App\Http\Controllers\VillaManager\VillaManagerController;
use Illuminate\Support\Facades\Route;

Route::controller(VillaManagerController::class)
    ->as('villa-manager.')
    ->prefix('villa-manager')->group(function () {
        Route::get('', 'index')->name('index');
        Route::POST('/datatable', 'datatable')->name('datatable');
        Route::post('/crup', 'crup')->name('crup');
        Route::get('/edit/{id?}', 'edit')->name('edit');
        Route::get('/detail/{id?}', 'detail')->name('detail');
        Route::get('/detail-label/{id?}', 'detailLabel')->name('detail-label');
        Route::delete('hapus/{id?}', 'destroy')->name('delete');
        Route::post('import', 'import')->name('import');
    });
