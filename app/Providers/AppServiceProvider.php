<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\PageSection;
use App\Models\Property;
use App\Models\RateRule;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\Unit;
use App\Models\User;
use App\Support\ContentCacheObserver;
use Carbon\CarbonImmutable;
use Filament\Support\Facades\FilamentTimezone;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::pattern('locale', implode('|', array_keys(config('locales'))));
        URL::defaults(['locale' => app()->getLocale()]);
        FilamentTimezone::set(config('booking.timezone'));

        RateLimiter::for('villa-availability', function (Request $request): Limit {
            return Limit::perMinute(60)
                ->by($request->ip())
                ->response(fn (Request $request, array $headers) => response()->json(
                    ['message' => __('booking.errors.too_many_requests')],
                    429,
                    $headers,
                ));
        });

        $this->configureDefaults();
        $this->configureAdminAuthorization();

        foreach ([PageSection::class, Testimonial::class, Faq::class, GalleryItem::class, Unit::class, Property::class, Setting::class, Media::class, RateRule::class] as $model) {
            $model::observe(ContentCacheObserver::class);
        }
    }

    private function configureAdminAuthorization(): void
    {
        Gate::before(function (User $user, string $ability, array $arguments): ?bool {
            if ($user->role !== UserRole::Staff) {
                return null;
            }

            $model = $arguments[0] ?? null;
            $modelClass = is_object($model) ? get_class($model) : $model;

            if (! is_string($modelClass) || ! class_exists($modelClass)) {
                return null;
            }

            $allowed = match ($modelClass) {
                Booking::class => in_array($ability, ['viewAny', 'view', 'create', 'update'], true),
                BlockedDate::class => in_array($ability, ['viewAny', 'view', 'create', 'update', 'delete'], true),
                Unit::class => in_array($ability, ['viewAny', 'view'], true),
                default => false,
            };

            return $allowed ? null : false;
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        Model::shouldBeStrict();
        Model::preventLazyLoading(! app()->isProduction());
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());
        Model::preventAccessingMissingAttributes(! app()->isProduction());

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
