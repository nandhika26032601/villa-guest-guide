<?php

use App\Http\Controllers\Admin\Tools\ToolsPermissionController;
use App\Http\Controllers\Admin\Tools\ToolsRoleController;
use App\Http\Controllers\Admin\Tools\ToolsUserController;
use Illuminate\Support\Facades\Route;

Route::prefix('/tools')
    ->group(function () {
        Route::prefix('/user')
            ->group(function () {
                Route::get('', [ToolsUserController::class, 'index'])->name('admin.tools.user');
                Route::get('/data', [ToolsUserController::class, 'data'])->name('admin.tools.user.data');
                Route::get('/data-nik', [ToolsUserController::class, 'data_nik'])->name('admin.tools.user.data-nik');
                Route::post('/crup', [ToolsUserController::class, 'crup'])->name('admin.tools.user.crup');
                Route::get('/sync/{id?}', [ToolsUserController::class, 'sync'])->name('admin.tools.user.sync');
                Route::get('/hapus/{id?}', [ToolsUserController::class, 'hapus'])->name('admin.tools.user.hapus');
                Route::get('/detail/{id?}/{name?}', [ToolsUserController::class, 'detail'])->name('admin.tools.user.detail');
                Route::get('/data-role', [ToolsUserController::class, 'data_role'])->name('admin.tools.user.data-role');
                Route::get('/spinner', [ToolsUserController::class, 'spinner'])->name('admin.tools.user.spinner');
                Route::post('/crup-role', [ToolsUserController::class, 'crup_role'])->name('admin.tools.user.crup-role');
                Route::get('/hapus-role/{user_id?}/{id?}', [ToolsUserController::class, 'hapus_role'])->name('admin.tools.user.hapus-role');
            });

        Route::prefix('/permission')
            ->group(function () {
                Route::get('', [ToolsPermissionController::class, 'index'])->name('admin.tools.permission');
                Route::get('/data', [ToolsPermissionController::class, 'data'])->name('admin.tools.permission.data');
                Route::post('/crup', [ToolsPermissionController::class, 'crup'])->name('admin.tools.permission.crup');
                Route::get('/edit/{id?}', [ToolsPermissionController::class, 'edit'])->name('admin.tools.permission.edit');
                Route::get('/hapus/{id?}', [ToolsPermissionController::class, 'hapus'])->name('admin.tools.permission.hapus');
            });

        Route::prefix('/role')
            ->group(function () {
                Route::get('', [ToolsRoleController::class, 'index'])->name('admin.tools.role');
                Route::get('/data', [ToolsRoleController::class, 'data'])->name('admin.tools.role.data');
                Route::post('/crup', [ToolsRoleController::class, 'crup'])->name('admin.tools.role.crup');
                Route::get('/edit/{id?}', [ToolsRoleController::class, 'edit'])->name('admin.tools.role.edit');
                Route::get('/hapus/{id?}', [ToolsRoleController::class, 'hapus'])->name('admin.tools.role.hapus');
                Route::get('/detail/{id?}/{name?}', [ToolsRoleController::class, 'detail'])->name('admin.tools.role.detail');
                Route::get('/spinner', [ToolsRoleController::class, 'spinner'])->name('admin.tools.role.spinner');
                Route::get('/data-permission', [ToolsRoleController::class, 'data_permission'])->name('admin.tools.role.data-permission');
                Route::post('/crup-permission', [ToolsRoleController::class, 'crup_permission'])->name('admin.tools.role.crup-permission');
                Route::get('/hapus-permission/{role_id?}/{id?}', [ToolsRoleController::class, 'hapus_permission'])->name('admin.tools.role.hapus-permission');
            });
    });
