<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\PageSectionType;
use App\Http\Resources\Public\PublicGalleryItemResource;
use App\Http\Resources\Public\PublicPageSectionResource;
use App\Http\Resources\Public\PublicTestimonialResource;
use App\Http\Resources\Public\PublicUnitResource;
use App\Models\GalleryItem;
use App\Models\PageSection;
use App\Models\Testimonial;
use App\Models\Unit;
use App\Support\PageSectionCache;
use App\Support\PublicImageData;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

final class PublicHomeData
{
    /**
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        $locale = (string) app()->getLocale();
        $sections = Cache::remember(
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
        );

        $source = $this->sourceSetting(PageSectionType::FeaturedVillas);
        $villas = $this->villas($source);
        $navigation = $this->navigation($sections);

        return [
            'sections' => $sections,
            'og_image' => $this->ogImage(),
            'villas' => PublicUnitResource::collection($villas)->resolve(),
            'testimonials' => PublicTestimonialResource::collection(
                $this->testimonials($this->sourceSetting(PageSectionType::Testimonials)),
            )->resolve(),
            'gallery' => $this->gallery($sections),
            'navigation' => $navigation,
            'overlapsHero' => collect($sections)->contains(
                fn (array $section): bool => $section['type'] === PageSectionType::Hero->value
                    && (bool) ($section['image']['original'] ?? null),
            ),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $sections
     * @return array<string, mixed>
     */
    private function navigation(array $sections): array
    {
        $anchors = [
            'villas' => collect($sections)->contains(
                fn (array $section): bool => $section['type'] === PageSectionType::FeaturedVillas->value,
            ),
        ];

        $pages = collect([
            'villas' => 'villas.index',
            'experience' => 'facilities.index',
            'gallery' => 'gallery.index',
            'story' => 'about.index',
        ])->filter(fn (string $route): bool => Route::has($route))
            ->map(fn (string $route): string => route($route, ['locale' => app()->getLocale()]))
            ->map(fn (string $href, string $key): array => ['key' => $key, 'href' => $href])
            ->values()
            ->all();

        $villaPage = collect($pages)->firstWhere('key', 'villas');

        return [
            'pages' => $pages,
            'anchors' => $anchors,
            'cta_href' => $villaPage['href'] ?? ($anchors['villas'] ? '#villas' : null),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $sections
     * @return array<int, array<string, mixed>>
     */
    private function gallery(array $sections): array
    {
        $section = collect($sections)->first(
            fn (array $section): bool => $section['type'] === PageSectionType::Gallery->value,
        );

        if ($section === null) {
            return [];
        }

        $limit = is_numeric($section['settings']['limit'] ?? null)
            ? max(1, min(6, (int) $section['settings']['limit']))
            : 6;

        return PublicGalleryItemResource::collection(
            GalleryItem::query()
                ->where('is_active', true)
                ->whereHas('media', fn ($query) => $query->where('collection_name', 'gallery'))
                ->with('media')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit($limit)
                ->get(),
        )->resolve();
    }

    /**
     * @param  array<string, mixed>  $setting
     * @return array<int, Unit>
     */
    private function villas(array $setting): array
    {
        $query = Unit::query()
            ->where('is_active', true)
            ->with('media');

        if ($setting['source'] === 'featured') {
            $units = (clone $query)
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit($setting['limit'])
                ->get();

            if ($units->isNotEmpty()) {
                return $units->all();
            }
        }

        return $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit($setting['limit'])
            ->get()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $setting
     * @return array<int, Testimonial>
     */
    private function testimonials(array $setting): array
    {
        $query = Testimonial::query()
            ->where('is_active', true)
            ->with('media');

        if ($setting['source'] === 'featured') {
            $rows = (clone $query)
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit($setting['limit'])
                ->get();

            if ($rows->isNotEmpty()) {
                return $rows->all();
            }
        }

        return $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit($setting['limit'])
            ->get()
            ->all();
    }

    /**
     * @return array{source: string, limit: int}
     */
    private function sourceSetting(PageSectionType $type): array
    {
        $section = PageSection::query()
            ->forPage('home')
            ->active()
            ->where('type', $type)
            ->first();

        $settings = $section !== null ? $section->settings : [];

        $source = ($settings['source'] ?? '') === 'latest'
            ? 'latest'
            : 'featured';

        $limit = is_numeric($settings['limit'] ?? null)
            ? (int) $settings['limit']
            : 3;

        return [
            'source' => $source,
            'limit' => $limit > 0 ? min(12, $limit) : 3,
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
}
