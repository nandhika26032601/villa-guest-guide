<?php

use App\Helpers\UserManagement\PermissionHelper;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

require __DIR__ . '/auth.php';

Route::middleware([
    'auth',
    'has.role',
])
    ->group(
        function () {

            Route::post('/switch-mode/{mode}', function ($mode) {
                if (!in_array($mode, ['user', 'admin'])) {
                    abort(403);
                }
                session(['mode' => $mode]);
                return  to_route('dashboard', [
                    'locale' => Session::get('locale', 'id')
                ]);
            })->name('switch.mode');

            Route::prefix('{locale}')->group(function () {
                Route::get('/settingLocale/{x}', [HomeController::class, 'settingLocale'])->name('setting.locale');

                Route::middleware('permission:' . PermissionHelper::MenuDashboardText)->group(function () {
                    Route::controller(DashboardController::class)->prefix('dashboard')->group(function () {
                        Route::get('', 'index')->name('dashboard');
                    });
                });

                // master
                Route::middleware('permission:' . PermissionHelper::MenuDataMasterText)->group(function () {
                    require __DIR__ . '/master/supplier.php';
                    require __DIR__ . '/master/customer.php';
                    require __DIR__ . '/master/item.php';
                    require __DIR__ . '/master/bom.php';
                });

                // tools
                Route::middleware('permission:' . PermissionHelper::MenuUserManagementText)->group(function () {
                    require __DIR__ . '/tools/tool.php';
                });

                Route::as('reference.')->group(function () {
                    require __DIR__ . '/reference/country.php';
                    require __DIR__ . '/reference/account.php';
                    require __DIR__ . '/reference/category.php';
                    require __DIR__ . '/reference/unit.php';
                    require __DIR__ . '/reference/reference.php';
                });
            });
        }
    );
