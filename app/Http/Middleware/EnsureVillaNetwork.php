<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

class EnsureVillaNetwork
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $allowedNetworks = config(
            'aruba.allowed_networks',
            []
        );

        $ipAddress = $request->ip();

        abort_unless(
            $ipAddress &&
                !empty($allowedNetworks) &&
                IpUtils::checkIp(
                    $ipAddress,
                    $allowedNetworks
                ),
            403,
            'This service is only available within the villa network.'
        );

        $response = $next($request);

        $response->headers->set(
            'Cache-Control',
            'private, no-store, max-age=0'
        );

        return $response;
    }
}
