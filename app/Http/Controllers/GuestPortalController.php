<?php

namespace App\Http\Controllers;

use App\Models\VillaManager\VillaWifi as VillaManagerVillaWifi;
use Illuminate\Http\Request;

class GuestPortalController extends Controller
{
    public function connect(Request $request, string $id)
    {
        abort_unless(
            config('aruba.captive_portal_enabled'),
            403,
            'Captive portal is disabled.'
        );

        $wifi = VillaManagerVillaWifi::query()
            ->where('id', $id)
            ->where('is_active', true)
            ->where('connection_type', 'captive_portal')
            ->firstOrFail();

        return response(
            config('aruba.acknowledgement'),
            200
        )->withHeaders([
            'Content-Type' => 'text/plain',
            'Cache-Control' => 'no-store',
        ]);
    }
}
