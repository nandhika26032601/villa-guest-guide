<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $routeLocale = $request->route('locale');

        $localeAuth = auth()->user()?->last_locale;


        if (in_array($localeAuth, ['en', 'id'], true)) {
            $locale = $localeAuth;
        } elseif (in_array($routeLocale, ['en', 'id'], true)) {
            $locale = $routeLocale;
        } else {
            $locale = Session::get('locale', 'en');
        }

        if (!in_array($locale, ['en', 'id'], true)) {
            $locale = 'en';
        }


        Session::put('locale', $locale);

        App::setLocale($locale);

        if (
            auth()->check() &&
            in_array($localeAuth, ['en', 'id'], true) &&
            in_array($routeLocale, ['en', 'id'], true) &&
            $routeLocale !== $localeAuth
        ) {
            $route = $request->route();

            if ($route && $route->getName()) {
                $parameters = $route->parameters();

                $parameters['locale'] = $localeAuth;

                return redirect()->route(
                    $route->getName(),
                    $parameters
                );
            }
        }

        return $next($request);
    }
}
