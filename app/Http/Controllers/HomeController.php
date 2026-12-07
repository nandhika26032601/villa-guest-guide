<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\GuestGuideService;
use App\Services\VillaManager\VillaManagerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, GuestGuideService $service)
    {
        $data = $service->getData();
        Log::info('ARUBA CAPTIVE PORTAL INDEX', [
            'url' => $request->url(),
            'host' => $request->getHost(),
            'ip' => $request->ip(),
            'query' => $request->query(),
            'has_session_cookie' => $request->hasCookie(
                config('session.cookie')
            ),
        ]);
        return view('guest-guide.index', compact('data'));
        // return redirect()->route('dashboard', ['locale' => app()->getLocale()]);
    }

    public function settingLocale(Request $request)
    {
        $locale = $request->x;
        User::where('nik', Auth::user()->nik)->update([
            'last_locale' => $locale,
        ]);
        return redirect()->route('dashboard', ['locale' => $locale]);
    }

    public function contacts(VillaManagerService $service)
    {
        return response()->json([
            'contacts' => $service->getContacts(),
        ])->header('Cache-Control', 'no-store');
    }

    public function home()
    {
        return redirect()->route('dashboard', ['locale' => app()->getLocale()]);
    }
}
