<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\PageSectionType;
use App\Http\Resources\Public\PublicPageSectionResource;
use App\Http\Resources\Public\PublicTestimonialResource;
use App\Http\Resources\Public\PublicUnitResource;
use App\Models\PageSection;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\Unit;
use App\Support\PageSectionCache;
use App\Support\PublicImageData;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

final class PublicHomeData
{
    /**
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        $locale = (string) app()->getLocale();

        return [
            'sections' => Cache::remember(
                PageSectionCache::key('home', $locale),
                3600,
                fn (): array => PublicPageSectionResource::collection(
                    PageSection::query()
                        ->forPage('home')
                        ->active()
                        ->ordered()
                        ->with('media')
                        ->get(),
                )->resolve(),
            ),
            'og_image' => $this->ogImage(),
            'villas' => Inertia::defer(fn (): array => PublicUnitResource::collection(
                Unit::query()
                    ->where('is_active', true)
                    ->with('media')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->limit($this->limit())
                    ->get(),
            )->resolve()),
            'testimonials' => Inertia::defer(fn (): array => PublicTestimonialResource::collection(
                Testimonial::query()
                    ->where('is_active', true)
                    ->with('media')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->limit($this->limit())
                    ->get(),
            )->resolve()),
        ];
    }

    private function ogImage(): string
    {
        $hero = PageSection::query()
            ->forPage('home')
            ->active()
            ->where('type', PageSectionType::Hero)
            ->ordered()
            ->with('media')
            ->first();

        $image = PublicImageData::og($hero, 'background');

        if ($image !== '') {
            return $image;
        }

        $unit = Unit::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with('media')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        return PublicImageData::og($unit, 'cover') ?: PublicImageData::url('og-default.jpg');
    }

    private function limit(): int
    {
        $value = Setting::query()
            ->where('key', 'limit')
            ->value('value');

        return is_numeric($value) ? max(1, (int) $value) : 3;
    }
}
