<?php

use App\Helpers\UserManagement\PermissionHelper;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestPortalController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
Route::get('/home', [HomeController::class, 'home'])
    ->name('home.index');

Route::get(
    '/guest-guide/contacts',
    [HomeController::class, 'contacts']
)
    ->withoutMiddleware([VerifyCsrfToken::class])->name('guest-guide.contacts');

// Route::post('/guest-guide/wifi/{id}/connect', [
//     GuestPortalController::class,
//     'connect'
// ])->name('guest-guide.wifi.connect');

Route::prefix('captive-portal')
    ->name('captive-portal.')
    ->group(function () {

        Route::get('/{id}', [
            GuestPortalController::class,
            'portal'
        ])->name('index');

        Route::get('/{id}/connect', [
            GuestPortalController::class,
            'connect'
        ])->name('connect');
    });

Route::get('/aruba-test', function () {

    Log::info('ARUBA TEST ACKNOWLEDGEMENT', [
        'url' => request()->fullUrl(),
        'ip' => request()->ip(),
        'scheme' => request()->getScheme(),
    ]);

    return response('InstantOn.Acknowledge', 200)
        ->withHeaders([
            'Content-Type' => 'text/plain',
            'Cache-Control' => 'no-store',
        ]);
});


require __DIR__ . '/auth.php';

Route::middleware([
    'auth',
    'has.role',
    'setlocale'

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

                // tools
                Route::middleware('permission:' . PermissionHelper::MenuUserManagementText)->group(function () {
                    require __DIR__ . '/tools/tool.php';
                });

                // villa manager
                Route::middleware('permission:' . PermissionHelper::MenuVillaManagerText)->group(function () {
                    require __DIR__ . '/villa-manager/villa-manager.php';
                    require __DIR__ . '/villa-manager/villa-wifis.php';
                    require __DIR__ . '/villa-manager/meal.php';
                    require __DIR__ . '/villa-manager/beverage.php';
                    require __DIR__ . '/villa-manager/emergency-number.php';
                    require __DIR__ . '/villa-manager/nearest-hospital.php';
                });
            });

            Route::get('logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);
        }
    );
