<?php

use App\Helpers\UserManagement\PermissionHelper;
use App\Http\Controllers\Master\Bom\BomController;
use App\Http\Controllers\Master\Bom\BomDetailController;
use Illuminate\Support\Facades\Route;

Route::middleware('permission:' . PermissionHelper::MenuMasterBomText)->group(function () {
    Route::controller(BomController::class)
        ->as('bom.')
        ->prefix('bom')->group(function () {
            Route::get('', 'index')->name('index');
            Route::POST('/datatable', 'datatable')->name('datatable');
            Route::post('/crup', 'crup')->name('crup');
            Route::get('/edit/{id?}', 'edit')->name('edit');
            Route::get('/detail/{id?}', 'detail')->name('detail');
            Route::get('/detail-label/{id?}', 'detailLabel')->name('detail-label');
            Route::delete('hapus/{id?}', 'destroy')->name('delete');
            Route::post('import', 'import')->name('import');
        });

    // bom detail
    Route::controller(BomDetailController::class)
        ->as('bom-detail.')
        ->prefix('bom-detail')->group(function () {
            Route::get('', 'index')->name('index');
            Route::POST('/datatable', 'datatable')->name('datatable');
            Route::post('/crup', 'crup')->name('crup');
            Route::get('/edit/{id?}', 'edit')->name('edit');
            Route::get('/detail/{id?}', 'detail')->name('detail');
            Route::get('/detail-label/{id?}', 'detailLabel')->name('detail-label');
            Route::delete('hapus/{id?}', 'destroy')->name('delete');
            Route::post('import', 'import')->name('import');
        });
});
