<?php

// app/Http/Controllers/Auth/AuthenticatedSessionController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\Auth\ExternalAuthService;
use App\Services\Hrips\HripsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display login page.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function store(
        Request $requestForm,
        LoginRequest $request,
        ExternalAuthService $externalAuthService,
        HripsService $hripsService
    ) {

        $credentials = $request->validated();

        /**
         * External Authentication
         */
        $authExternal = $externalAuthService->login(
            $credentials['nik'],
            $credentials['password']
        );

        if ($authExternal->success != 200) {
            return response()->json([
                'message' => $authExternal->message
            ], 422);
        }

        /**
         * Check Local User
         */
        $user = User::where(
            'nik',
            $authExternal->data->nik
        )->first();

        if (!$user) {
            $request->writeLog($request, false);
            return response()->json([
                'message' => 'You dont have permission to access this'
            ], 403);
        }

        /**
         * Check User Status
         */
        if ($user->status != 'aktif') {
            $request->writeLog($request, false);
            return response()->json([
                'message' => 'Account Not Active :('
            ], 403);
        }

        /**
         * Single Login Token
         */
        if (app()->environment('production')) {

            $token = bcrypt(
                uniqid() .
                    rand(1000000, 9999999) .
                    now()
            );

            Cookie::queue(
                'all_login',
                $token,
                60 * 24
            );

            $hripsService->updateToken(
                $authExternal->data->nik,
                $token
            );
        }

        /**
         * Login User
         */
        Auth::login($user);

        /**
         * Regenerate Session
         */
        $request->session()->regenerate();

        /**
         * Set Locale
         */
        Session::put('locale', $user->last_locale);

        App::setLocale($user->last_locale);

        /**
         * Redirect
         */
        $request->writeLog($request, true);
        return response()->json([
            'url' => route('dashboard', [
                'locale' => Session::get('locale', 'id')
            ])
        ]);
    }

    /**
     * Logout User
     */
    public function destroy(
        Request $request,
        HripsService $hripsService
    ) {

        if (app()->environment('production')) {

            Cookie::queue('all_login', '', -1);

            if (Auth::check()) {
                $hripsService->updateToken(
                    Auth::user()->nik,
                    null
                );
            }
        }

        /**
         * Logout
         */
        Auth::guard('web')->logout();

        /**
         * Destroy Session
         */
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
