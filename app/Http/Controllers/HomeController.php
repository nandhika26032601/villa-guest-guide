<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
    public function index()
    {
        return view('guest-guide.index', [
            'guide' => config('villa-guest-guide'),
        ]);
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
}
