<?php

namespace App\Providers\Filament;

use App\Enums\UserRole;
use App\Filament\Pages\ManageContent;
use App\Models\User;
use Filament\Auth\Http\Responses\Contracts\LogoutResponse;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use function Filament\Support\original_request;

class AdminPanelProvider extends PanelProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->bind(LogoutResponse::class, fn (): LogoutResponse => new class implements LogoutResponse
        {
            /**
             * Create an HTTP response that represents the object.
             *
             * @param  Request  $request
             */
            public function toResponse($request): RedirectResponse
            {
                return redirect()->route('login', ['locale' => (string) config('app.locale')]);
            }
        });
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->colors([
                'primary' => Color::hex('#A8552F'),
                'info' => Color::hex('#2F6F73'),
                'success' => Color::hex('#6B7F5E'),
                'warning' => Color::hex('#C2673F'),
                'danger' => Color::hex('#B3261E'),
                'gray' => Color::hex('#5A5148'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->navigationGroups([
                NavigationGroup::make()->label(__('admin.groups.dashboard')),
                NavigationGroup::make()->label(__('admin.groups.booking')),
                NavigationGroup::make()->label(__('admin.groups.villa')),
                NavigationGroup::make()->label(__('admin.groups.content')),
                NavigationGroup::make()->label(__('admin.groups.settings')),
            ])
            ->navigationItems($this->contentNavigationItems())
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    /**
     * @return array<int, NavigationItem>
     */
    private function contentNavigationItems(): array
    {
        $pages = [
            'home' => 'home',
            'about' => 'our_story',
            'facilities' => 'facilities',
            'gallery' => 'gallery',
            'contact' => 'contact',
            'faq' => 'faq',
            'legal-terms' => 'legal_terms',
            'legal-privacy' => 'legal_privacy',
            'legal-cancellation' => 'legal_cancellation',
        ];

        return collect($pages)
            ->map(fn (string $label, string $page): NavigationItem => NavigationItem::make(__("admin.navigation.{$label}"))
                ->visible(function (): bool {
                    $user = Filament::auth()->user();

                    return $user instanceof User && $user->role === UserRole::Admin;
                })
                ->group(__('admin.groups.content'))
                ->url(fn (): string => ManageContent::getUrl(['page' => $page]))
                ->isActiveWhen(fn (): bool => original_request()->routeIs('filament.admin.pages.content')
                    && original_request()->route('page') === $page))
            ->values()
            ->all();
    }
}
