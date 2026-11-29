<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $routeLocale = $request->route('locale');
        $locale = is_string($routeLocale) && array_key_exists($routeLocale, config('locales'))
            ? $routeLocale
            : $request->session()->get('locale', config('app.locale'));

        if (! is_string($locale) || ! array_key_exists($locale, config('locales'))) {
            $locale = config('app.fallback_locale');
        }

        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);

        if (is_string($routeLocale) && array_key_exists($routeLocale, config('locales'))) {
            $request->session()->put('locale', $locale);
        }

        $dashboard = route('dashboard', ['locale' => $locale], false);
        $home = route('home', ['locale' => $locale], false);

        config([
            'fortify.home' => $dashboard,
            'fortify.redirects.login' => $dashboard,
            'fortify.redirects.register' => $dashboard,
            'fortify.redirects.logout' => $home,
            'fortify.redirects.password-reset' => route('login', ['locale' => $locale], false),
            'fortify.redirects.email-verification' => $dashboard,
            'fortify.redirects.password-confirmation' => $dashboard,
        ]);

        return $next($request);
    }
}
