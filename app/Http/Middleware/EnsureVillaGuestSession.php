<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVillaGuestSession
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $guest = $request->session()->get('villa_guest');

        abort_unless(
            is_array($guest) &&
                isset(
                    $guest['ip_address'],
                    $guest['expires_at']
                ) &&
                $guest['expires_at'] > now()->timestamp &&
                $guest['ip_address'] === $request->ip(),
            403,
            'Guest session is invalid or has expired.'
        );

        return $next($request);
    }
}
