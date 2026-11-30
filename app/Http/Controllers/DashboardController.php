<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\SettingKey;
use App\Enums\UserRole;
use App\Models\PageSection;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\Unit;
use App\Models\User;
use App\Support\MediaAltFields;
use App\Support\PageSectionCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

final class DashboardController extends Controller
{
    public function index(Request $request): Response|SymfonyResponse
    {
        $user = $request->user();

        if ($user instanceof User && $user->role === UserRole::Admin) {
            if ($request->header('X-Inertia')) {
                return Inertia::location(route('filament.admin.pages.dashboard'));
            }

            return redirect()->route('filament.admin.pages.dashboard');
        }

        if ($user instanceof User && $user->role === UserRole::Staff) {
            if ($request->header('X-Inertia')) {
                return Inertia::location(route('filament.admin.resources.bookings.index'));
            }

            return redirect()->route('filament.admin.resources.bookings.index');
        }

        $locale = (string) app()->getLocale();
        $limit = $this->limit();

        $sections = Cache::remember(
            PageSectionCache::key('home', $locale),
            3600,
            fn (): array => PageSection::query()
                ->forPage('home')
                ->active()
                ->ordered()
                ->with('media')
                ->get()
                ->map(fn (PageSection $section): array => [
                    'key' => $section->key,
                    'type' => $section->type->value,
                    'content' => $this->content($section, $locale),
                    'image' => $section->getFirstMediaUrl('background'),
                    'image_alt' => MediaAltFields::alt($section, 'background', $this->content($section, $locale)['title'] ?? ''),
                ])
                ->all(),
        );

        $villas = Unit::query()
            ->where('is_active', true)
            ->with('media')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit($limit)
            ->get()
            ->map(fn (Unit $unit): array => [
                'slug' => $unit->slug,
                'name' => $this->translation($unit->getTranslations('name'), $locale),
                'summary' => $this->translation($unit->getTranslations('summary'), $locale),
                'base_price' => $unit->base_price,
                'bedrooms' => $unit->bedrooms,
                'max_guests' => $unit->max_guests,
                'cover' => $unit->getFirstMediaUrl('cover'),
                'cover_alt' => MediaAltFields::alt($unit, 'cover', $this->translation($unit->getTranslations('name'), $locale)),
            ])
            ->all();

        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->with('media')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit($limit)
            ->get()
            ->map(fn (Testimonial $testimonial): array => [
                'name' => $testimonial->guest_name,
                'role' => $this->translation($testimonial->getTranslations('role'), $locale),
                'quote' => $this->translation($testimonial->getTranslations('quote'), $locale),
                'rating' => $testimonial->rating,
                'photo' => $testimonial->getFirstMediaUrl('photo'),
                'photo_alt' => MediaAltFields::alt($testimonial, 'photo', (string) $testimonial->guest_name),
            ])
            ->all();

        return Inertia::render('Dashboard', [
            'sections' => $sections,
            'villas' => $villas,
            'testimonials' => $testimonials,
        ]);
    }

    private function limit(): int
    {
        $value = Setting::query()
            ->where('key', SettingKey::Limit->value)
            ->value('value');

        return is_numeric($value) ? max(1, (int) $value) : 3;
    }

    /**
     * @return array<string, string>
     */
    private function content(PageSection $section, string $locale): array
    {
        $translations = $section->getTranslations('content');
        $content = $translations[$locale] ?? $translations['id'] ?? [];

        if (! is_array($content)) {
            return [];
        }

        $values = [];

        foreach ($content as $key => $value) {
            if (! is_string($key)) {
                continue;
            }

            $values[$key] = is_scalar($value) ? (string) $value : '';
        }

        return $values;
    }

    /**
     * @param  array<string, mixed>  $translations
     */
    private function translation(array $translations, string $locale): string
    {
        $value = $translations[$locale] ?? $translations['id'] ?? '';

        return is_string($value) ? $value : '';
    }
}
