<?php

use App\Helpers\UserManagement\PermissionHelper;
use App\Http\Controllers\Master\CustomerController;
use App\Http\Controllers\Master\SupplierController;
use Illuminate\Support\Facades\Route;

Route::middleware('permission:' . PermissionHelper::MenuMasterPelangganText)->group(function () {
    Route::controller(CustomerController::class)
        ->as('customer.')
        ->prefix('customer')->group(function () {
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
