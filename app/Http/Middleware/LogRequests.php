<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class LogRequests
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->route() && config('logging.log_request_enabled')) {

            $user = $request->user();
            $dataRequests = $request->except(['password', 'password_confirmation']);

            Log::channel('request')->info('User Request', [
                'user' => !$user ? 'guest' : $user->nik,
                'http_method' => $request->method(),
                'full_url' => $request->fullUrl(),
                'route' => $request->route()->getActionName(),
                'device' => $request->userAgent() ?? 'Unknown Device',
                'data_request' => Arr::query($dataRequests),
                'client_ip' => $request->getClientIp(),
            ]);
        }

        return $next($request);
    }
}
