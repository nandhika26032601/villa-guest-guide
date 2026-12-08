<?php

namespace App\Http\Controllers;

use App\Models\VillaManager\VillaWifi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class GuestPortalController extends Controller
{
    public function connect(Request $request, string $id)
    {
        Log::info('ARUBA CONNECT PRODUCTION', [
            'wifi_id' => $id,
            'url' => $request->fullUrl(),
            'host' => $request->getHost(),
            'scheme' => $request->getScheme(),
            'is_secure' => $request->isSecure(),
            'ip' => $request->ip(),
            'method' => $request->method(),
            'query' => $request->query(),

            'captive_portal_enabled' =>
            config('aruba.captive_portal_enabled'),

            'acknowledgement' =>
            config('aruba.acknowledgement'),

            'has_session_cookie' =>
            $request->hasCookie(config('session.cookie')),
        ]);

        abort_unless(
            config('aruba.captive_portal_enabled'),
            403
        );

        $wifi = VillaWifi::query()
            ->where('id', $id)
            ->where('is_active', true)
            ->where('connection_type', 'captive_portal')
            ->firstOrFail();

        $request->validate([
            'accepted' => ['required', 'accepted'],
        ]);

        $ipAddress = $request->ip();

        $acknowledgement = config('aruba.acknowledgement');

        abort_if(
            blank($acknowledgement),
            503,
            'Captive portal configuration is unavailable.'
        );

        /*
        * Regenerate session.
        */
        $request->session()->regenerate();

        /*
        * Register guest session.
        */
        $guest = [
            'id' => (string) Str::uuid(),
            'wifi_id' => $wifi->id,
            'ssid' => $wifi->ssid,
            'ip_address' => $ipAddress,
            'connected_at' => now()->timestamp,
            'expires_at' => now()->addMinutes(
                config('aruba.session_lifetime', 120)
            )->timestamp,
        ];

        $request->session()->put(
            'villa_guest',
            $guest
        );

        /*
        * Logging acknowledgement.
        */
        Log::info('Villa captive portal acknowledgement issued', [
            'guest_id' => $guest['id'],
            'wifi_id' => $wifi->id,
            'ssid' => $wifi->ssid,
            'ip_address' => $ipAddress,
        ]);

        /*
        * Return acknowledgement page.
        */
        return response()->view(
            'captive-portal.connected',
            [
                'wifi' => $wifi,
                'acknowledgement' => $acknowledgement,
                'redirectUrl' => route('home'),
            ],
            200
        )->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
    // Log::info('ARUBA CAPTIVE PORTAL CONNECT', [
    //     'url' => $request->url(),
    //     'host' => $request->getHost(),
    //     'ip' => $request->ip(),
    //     'method' => $request->method(),
    //     'query' => $request->query(),
    // ]);

    // return response('InstantOn.Acknowledge', 200)
    //     ->withHeaders([
    //         'Content-Type' => 'text/plain',
    //         'Cache-Control' => 'no-store',
    //     ]);



    public function portal(Request $request, string $id)
    {
        abort_unless(
            config('aruba.captive_portal_enabled'),
            403
        );

        $wifi = VillaWifi::query()
            ->where('id', $id)
            ->where('is_active', true)
            ->where('connection_type', 'captive_portal')
            ->firstOrFail();
        dd($wifi);
        $data = [
            'wifi' => $wifi,
        ];

        return view('captive-portal.index', $data);
    }
}
