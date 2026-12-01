<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Request;

final class PublicCanonical
{
    public static function for(Request $request, string $locale): string
    {
        if ($request->routeIs('villas.index')) {
            return route('villas.index', ['locale' => $locale]);
        }

        $segments = $request->segments();

        if (isset($segments[0]) && array_key_exists($segments[0], (array) config('locales'))) {
            array_shift($segments);
        }

        return url('/'.$locale.(count($segments) > 0 ? '/'.implode('/', $segments) : ''));
    }

    public static function noIndex(Request $request): bool
    {
        return $request->routeIs(
            'login',
            'register',
            'password.*',
            'verification.*',
            'settings.*',
            'dashboard',
        )
            || $request->is('admin', 'admin/*')
            || $request->is('*/settings', '*/settings/*');
    }
}
