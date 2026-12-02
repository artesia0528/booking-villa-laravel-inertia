<?php

use App\Enums\PageSectionType;
use App\Models\PageSection;
use App\Models\Unit;
use App\Models\User;
use App\Support\PublicImageData;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;
use Inertia\Ssr\BundleDetector;
use Inertia\Ssr\SsrErrorType;
use Inertia\Ssr\SsrRenderFailed;
use Inertia\Testing\AssertableInertia as Assert;
use Mockery\MockInterface;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

function attachOgConversionForTest(HasMedia $model, string $collection): Media
{
    $conversionModel = app($model::class);

    foreach ([640, 1024, 1600, 2400] as $width) {
        $conversionModel->addMediaConversion('w'.$width)->performOnCollections($collection)->format('webp');
    }

    $conversionModel->addMediaConversion('og')->performOnCollections($collection)->format('jpg');
    app()->instance($model::class, $conversionModel);

    $media = $model->getFirstMedia($collection);

    expect($media)->toBeInstanceOf(Media::class);

    Storage::disk($media->disk)->put(
        $media->getPathRelativeToRoot('og'),
        file_get_contents(public_path('og-default.jpg')),
    );

    return $media;
}

test('public home renders one canonical tag and one alternate per locale', function () {
    $html = $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->getContent();

    expect(substr_count($html, 'rel="canonical"'))->toBe(1)
        ->and(substr_count($html, 'hreflang="id"'))->toBe(1)
        ->and(substr_count($html, 'hreflang="en"'))->toBe(1)
        ->and(substr_count($html, 'hreflang="x-default"'))->toBe(1)
        ->and($html)->toContain(url('/id'));
});

test('home uses the static 1200 by 630 jpeg when no og conversion exists', function () {
    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('og_image', PublicImageData::url('og-default.jpg'))
            ->etc()
        );

    [$width, $height] = getimagesize(public_path('og-default.jpg'));

    expect($width)->toBe(1200)
        ->and($height)->toBe(630)
        ->and(filesize(public_path('og-default.jpg')))->toBeLessThanOrEqual(300 * 1024)
        ->and(mime_content_type(public_path('og-default.jpg')))->toBe('image/jpeg');
});

test('home prefers the hero og conversion over a featured unit cover', function () {
    $hero = PageSection::factory()->create([
        'page' => 'home',
        'key' => 'hero',
        'type' => PageSectionType::Hero,
    ]);
    $hero->addMediaFromString(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='))->usingFileName('hero.png')->toMediaCollection('background');
    $heroMedia = attachOgConversionForTest($hero, 'background');

    $unit = Unit::factory()->create(['is_active' => true, 'is_featured' => true]);
    $unit->addMediaFromString(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='))->usingFileName('cover.png')->toMediaCollection('cover');
    attachOgConversionForTest($unit, 'cover');

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('og_image', url($heroMedia->getUrl('og')))
            ->etc()
        );
});

test('home falls back to the featured unit og conversion', function () {
    $unit = Unit::factory()->create(['is_active' => true, 'is_featured' => true]);
    $unit->addMediaFromString(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='))->usingFileName('cover.png')->toMediaCollection('cover');
    $media = attachOgConversionForTest($unit, 'cover');

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('og_image', PublicImageData::url($media->getUrl('og')))
            ->etc()
        );
});

test('home falls back to client rendering when the SSR bundle is missing', function () {
    config([
        'inertia.ssr.enabled' => true,
        'inertia.ssr.bundle' => base_path('bootstrap/ssr/missing-for-test.mjs'),
        'inertia.ssr.ensure_bundle_exists' => true,
    ]);

    Vite::useHotFile(base_path('missing-vite-hot-for-test'));

    /** @var MockInterface&BundleDetector $detector */
    $detector = Mockery::mock(BundleDetector::class);
    $detector->shouldReceive('detect')->once()->andReturnNull();
    app()->instance(BundleDetector::class, $detector);

    Http::fake();
    Event::fake([SsrRenderFailed::class]);

    $html = $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->getContent();

    expect($html)->toContain('id="app"')
        ->not->toContain('data-server-rendered="true"');

    Http::assertNothingSent();
    Event::assertNotDispatched(SsrRenderFailed::class);
});

test('home falls back to client rendering when the SSR server is unavailable', function () {
    config([
        'inertia.ssr.enabled' => true,
        'inertia.ssr.ensure_bundle_exists' => true,
        'inertia.ssr.url' => 'http://127.0.0.1:13714',
    ]);

    Vite::useHotFile(base_path('missing-vite-hot-for-test'));
    expect(Vite::isRunningHot())->toBeFalse()
        ->and(config('inertia.ssr.enabled'))->toBeTrue();

    /** @var MockInterface&BundleDetector $detector */
    $detector = Mockery::mock(BundleDetector::class);
    $detector->shouldReceive('detect')->once()->andReturn(base_path('bootstrap/ssr/app.js'));
    app()->instance(BundleDetector::class, $detector);

    Http::fake([
        '*' => Http::response(['error' => 'Connection refused', 'type' => 'connection'], 500),
    ]);
    Event::fake([SsrRenderFailed::class]);

    $html = $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->getContent();

    expect($html)->toContain('id="app"')
        ->not->toContain('data-server-rendered="true"');

    Http::assertSentCount(1);
    Event::assertDispatched(
        SsrRenderFailed::class,
        fn (SsrRenderFailed $event): bool => $event->type === SsrErrorType::Connection,
    );
});

test('dashboard is noindex and has no canonical tag', function () {
    $user = User::factory()->create();

    $html = $this->actingAs($user)
        ->get(route('dashboard', ['locale' => 'id']))
        ->assertOk()
        ->getContent();

    expect($html)->toContain('name="robots" content="noindex,nofollow"')
        ->and(substr_count($html, 'rel="canonical"'))->toBe(0);
});
