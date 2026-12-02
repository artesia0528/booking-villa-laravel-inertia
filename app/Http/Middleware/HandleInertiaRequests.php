<?php

namespace App\Http\Middleware;

use App\Http\Resources\Public\PublicSettingsResource;
use App\Http\Resources\Public\PublicSiteResource;
use App\Models\Property;
use App\Models\Setting;
use App\Support\ContentCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'locale' => app()->getLocale(),
            'locales' => array_keys(config('locales')),
            'site' => fn (): array => Cache::remember(
                ContentCache::key('site', (string) app()->getLocale()),
                3600,
                fn (): array => PublicSiteResource::make(
                    Property::query()
                        ->where('is_active', true)
                        ->with('media')
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->first(),
                )->resolve(),
            ),
            'settings' => fn (): array => Cache::remember(
                ContentCache::key('settings', (string) app()->getLocale()),
                3600,
                fn (): array => PublicSettingsResource::make(
                    Setting::query()->get()->keyBy('key'),
                )->resolve(),
            ),
            'booking' => [
                'web_checkout_enabled' => config('booking.web_checkout_enabled'),
            ],
            'auth' => [
                'user' => fn () => $request->user()?->only('id', 'name', 'email'),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
