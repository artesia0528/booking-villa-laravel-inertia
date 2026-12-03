<?php

use App\Models\GalleryItem;
use App\Models\PageSection;
use App\Models\Testimonial;
use App\Models\Unit;
use App\Support\MediaConversions;
use App\Support\PageSectionCache;
use App\Support\PublicImageData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    PageSection::factory()->create([
        'page' => 'home',
        'key' => 'hero',
        'type' => 'hero',
        'content' => [
            'id' => ['title' => 'Villa Contoh'],
            'en' => ['title' => 'Sample Villa'],
        ],
    ]);
});

afterEach(function () {
    $locale = (string) app()->getLocale();
    Cache::forget(PageSectionCache::key('home', $locale));
});

function createFeaturedSection(array $settings = []): PageSection
{
    return PageSection::factory()->create([
        'page' => 'home',
        'key' => 'featured',
        'type' => 'featured_villas',
        'settings' => $settings,
        'content' => [
            'id' => ['title' => 'Pilihan kami'],
            'en' => ['title' => 'Our pick'],
        ],
    ]);
}

function createTestimonialsSection(array $settings = []): PageSection
{
    return PageSection::factory()->create([
        'page' => 'home',
        'key' => 'testimonials',
        'type' => 'testimonials',
        'settings' => $settings,
        'content' => [
            'id' => ['title' => 'Cerita tamu'],
            'en' => ['title' => 'Guest stories'],
        ],
    ]);
}

test('home serves hero and all active sections in the initial payload', function () {
    createFeaturedSection();
    createTestimonialsSection();
    Unit::factory()->count(2)->create(['is_featured' => true]);
    Testimonial::factory()->count(2)->create(['is_featured' => true]);

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('sections', 3)
            ->has('villas', 2)
            ->has('testimonials', 2)
            ->has('og_image')
            ->etc()
        );
});

test('home payload is not deferred', function () {
    createFeaturedSection();
    Unit::factory()->count(2)->create(['is_featured' => true]);

    $html = $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('villas', 2)
            ->etc()
        )
        ->getContent();

    expect($html)->not->toContain('"deferredProps":{"default"');
});

test('featured source returns featured units ordered by sort order', function () {
    createFeaturedSection(['source' => 'featured', 'limit' => 2]);

    $featured = Unit::factory()->create(['is_featured' => true]);
    Unit::factory()->create(['is_featured' => true]);
    Unit::factory()->create(['is_featured' => false]);

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('villas', 2)
            ->where('villas.0.slug', $featured->slug)
            ->etc()
        );
});

test('latest source returns the newest active units', function () {
    createFeaturedSection(['source' => 'latest', 'limit' => 3]);

    Unit::factory()->count(3)->create();
    $newest = Unit::query()->orderByDesc('id')->firstOrFail();

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('villas', 3)
            ->where('villas.0.slug', $newest->slug)
            ->etc()
        );
});

test('featured source falls back to latest when no featured unit exists', function () {
    createFeaturedSection(['source' => 'featured', 'limit' => 2]);

    $unit = Unit::factory()->create(['is_featured' => false]);

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('villas', 1)
            ->where('villas.0.slug', $unit->slug)
            ->etc()
        );
});

test('section limit is clamped between 3 and 12', function () {
    $section = createFeaturedSection(['limit' => 0]);
    Unit::factory()->count(4)->create();

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('villas', 3)->etc());

    $section->update(['settings' => ['limit' => 20]]);
    Unit::factory()->count(15)->create();
    Cache::forget(PageSectionCache::key('home', 'id'));

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('villas', 12)->etc());
});

test('inactive sections are excluded from the payload', function () {
    $section = createFeaturedSection(['limit' => 3]);
    Unit::factory()->create();

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('sections', 2)
            ->where('sections.1.type', 'featured_villas')
            ->where('navigation.anchors.villas', true)
            ->etc()
        );

    $section->update(['is_active' => false]);
    Cache::forget(PageSectionCache::key('home', 'id'));

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('sections', 1)
            ->where('navigation.anchors.villas', false)
            ->etc()
        );
});

test('soft deleted units never appear on home', function () {
    createFeaturedSection(['source' => 'latest', 'limit' => 3]);
    Unit::factory()->create()->delete();

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('villas', [])->etc());
});

test('villa anchor navigation disappears when the featured section is inactive', function () {
    $section = createFeaturedSection(['limit' => 3]);
    Unit::factory()->create();

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(
            fn (Assert $page) => $page->where('navigation.anchors.villas', true)->etc(),
        );

    $section->update(['is_active' => false]);
    Cache::forget(PageSectionCache::key('home', 'id'));

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(
            fn (Assert $page) => $page->where('navigation.anchors.villas', false)->etc(),
        );
});

test('home eager loads media without lazy loading', function () {
    createFeaturedSection();
    createTestimonialsSection();
    Unit::factory()->count(3)->create(['is_featured' => true]);
    Testimonial::factory()->count(3)->create(['is_featured' => true]);

    Model::preventLazyLoading();

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('villas', 3)
            ->has('testimonials', 3)
            ->etc()
        );
});

test('english home serves translated sections', function () {
    createFeaturedSection();
    Unit::factory()->create(['is_featured' => true]);

    $this->get(route('home', ['locale' => 'en']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('sections.0.content.title', 'Sample Villa')
            ->where('sections.1.content.title', 'Our pick')
            ->etc()
        );
});

function localeKeys(array $items, string $prefix = ''): array
{
    $keys = [];

    foreach ($items as $key => $value) {
        $path = $prefix === '' ? (string) $key : "$prefix.$key";

        if (is_array($value)) {
            $keys = [...$keys, ...localeKeys($value, $path)];
        } else {
            $keys[] = $path;
        }
    }

    return $keys;
}

test('vue locale files keep identical key structure', function () {
    $id = json_decode((string) file_get_contents(
        resource_path('js/locales/id.json'),
    ), true);
    $en = json_decode((string) file_get_contents(
        resource_path('js/locales/en.json'),
    ), true);

    expect(localeKeys($id))->toBe(localeKeys($en));
});

test('the public header keeps WhatsApp in the footer and not in the navbar', function () {
    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('settings.whatsapp_number', '6281234567890')
            ->where('navigation.pages', [
                ['key' => 'villas', 'href' => route('villas.index', ['locale' => 'id'])],
            ])
            ->etc()
        );
});

test('the public navigation only contains pages with registered routes', function () {
    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('navigation.pages', [
                ['key' => 'villas', 'href' => route('villas.index', ['locale' => 'id'])],
            ])
        );
});

test('the booking CTA points to the villas page now that the route exists', function () {
    createFeaturedSection();

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('navigation.cta_href', route('villas.index', ['locale' => 'id'])));
});

test('home gallery includes only active gallery items with images and respects its limit', function () {
    PageSection::factory()->create([
        'page' => 'home',
        'key' => 'gallery',
        'type' => 'gallery',
        'settings' => ['limit' => 2],
        'sort_order' => 50,
    ]);

    $items = [];

    foreach ([
        ['caption' => ['id' => 'Foto satu', 'en' => 'Photo one'], 'sort_order' => 1, 'is_active' => true, 'file' => 'gallery-one.png'],
        ['caption' => ['id' => 'Foto dua', 'en' => 'Photo two'], 'sort_order' => 2, 'is_active' => true, 'file' => 'gallery-two.png'],
        ['caption' => ['id' => 'Foto nonaktif', 'en' => 'Inactive photo'], 'sort_order' => 0, 'is_active' => false, 'file' => 'gallery-inactive.png'],
    ] as $definition) {
        $attributes = $definition;
        unset($attributes['file']);
        $item = GalleryItem::factory()->create($attributes);
        $items[] = $item;
        MediaConversions::withoutQueue(function () use ($item, $definition): void {
            $item
                ->addMediaFromBase64('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
                ->usingFileName($definition['file'])
                ->toMediaCollection('gallery');
        });
    }

    GalleryItem::factory()->create([
        'caption' => ['id' => 'Belum ada gambar', 'en' => 'No image yet'],
        'sort_order' => 3,
        'is_active' => true,
    ]);

    try {
        $this->get(route('home', ['locale' => 'id']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('gallery', 2)
                ->where('gallery.0.image.original', fn (string $url): bool => str_contains($url, 'gallery-one.png'))
                ->where('gallery.1.image.original', fn (string $url): bool => str_contains($url, 'gallery-two.png'))
                ->where('gallery.0.image.sources.640', fn ($url): bool => is_string($url))
            );
    } finally {
        foreach ($items as $item) {
            $item->clearMediaCollection('gallery');
        }
    }
});

test('hero image srcset is keyed by width and never sequential', function () {
    $required = getenv('REQUIRE_IMAGE_DRIVER') === '1';

    if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
        $required
            ? $this->fail('REQUIRE_IMAGE_DRIVER=1 but neither GD nor Imagick is loaded.')
            : $this->markTestSkipped('Requires the GD or Imagick extension.');
    }

    $hero = PageSection::query()->where('page', 'home')->where('key', 'hero')->firstOrFail();

    MediaConversions::withoutQueue(function () use ($hero): void {
        $hero
            ->addMediaFromBase64('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
            ->usingFileName('hero.png')
            ->toMediaCollection('background');
    });

    try {
        $image = PublicImageData::make($hero, 'background', 'hero', true);

        $widths = array_map(intval(...), array_keys($image['sources']));

        expect($widths)->toBe([640, 1024, 1600, 2400]);

        $srcset = collect($image['sources'])
            ->map(fn (string $url, int|string $width): string => $url.' '.$width.'w')
            ->values()
            ->implode(', ');

        expect($srcset)->toContain('640w')->toContain('1024w')->toContain('1600w')->toContain('2400w')
            ->and($srcset)->not->toContain(' 0w')->not->toContain(' 1w')->not->toContain(' 2w');
    } finally {
        $hero->getMedia('background')->each->delete();
    }
});

test('overlapsHero is true only for an active hero with a background image', function () {
    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('overlapsHero', false));

    $hero = PageSection::query()->where('page', 'home')->where('key', 'hero')->firstOrFail();

    MediaConversions::withoutQueue(function () use ($hero): void {
        $hero
            ->addMediaFromBase64('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
            ->usingFileName('hero.png')
            ->toMediaCollection('background');
    });

    try {
        $this->get(route('home', ['locale' => 'id']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('overlapsHero', true));
    } finally {
        $hero->getMedia('background')->each->delete();
    }
});
