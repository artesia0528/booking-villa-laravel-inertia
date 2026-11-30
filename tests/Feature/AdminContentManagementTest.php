<?php

use App\Filament\Resources\PageSections\Schemas\PageSectionForm;
use App\Filament\Resources\Settings\Schemas\SettingForm;
use App\Models\PageSection;
use App\Models\Testimonial;
use App\Models\Unit;
use App\Support\MediaAltFields;
use App\Support\PageSectionCache;
use Database\Seeders\PageSectionSeeder;
use Illuminate\Support\Facades\Cache;

test('the page section seeder is idempotent and keeps bilingual content', function () {
    $this->seed(PageSectionSeeder::class);
    $this->seed(PageSectionSeeder::class);

    $section = PageSection::query()
        ->where('page', 'home')
        ->where('key', 'hero')
        ->firstOrFail();

    expect(PageSection::query()->count())->toBe(11);
    expect($section->getTranslation('content', 'en')['title'])->toBe('Stay closer to the sea');
    expect($section->getTranslation('content', 'id')['title'])->toBe('Menginap lebih dekat dengan laut')
        ->and(PageSection::query()->where('page', 'legal-terms')->exists())->toBeTrue()
        ->and(PageSection::query()->where('page', 'legal-privacy')->exists())->toBeTrue()
        ->and(PageSection::query()->where('page', 'legal-cancellation')->exists())->toBeTrue()
        ->and(PageSection::query()->where('page', 'legal')->exists())->toBeFalse();
});

test('saving a page section flushes its cached translations', function () {
    $section = PageSection::factory()->create(['page' => 'home']);

    Cache::put(PageSectionCache::key('home', 'id'), 'stale');
    Cache::put(PageSectionCache::key('home', 'en'), 'stale');

    $section->update(['sort_order' => 5]);

    expect(Cache::has(PageSectionCache::key('home', 'id')))->toBeFalse();
    expect(Cache::has(PageSectionCache::key('home', 'en')))->toBeFalse();
});

test('page section normalization keeps only fields registered for the selected type', function () {
    $normalized = PageSectionForm::normalize([
        'type' => 'hero',
        'content' => [
            'id' => ['title' => 'Judul', 'unexpected' => 'diabaikan'],
            'en' => ['title' => 'Title'],
        ],
        'settings' => ['overlay' => '0.7', 'unexpected' => 'diabaikan'],
    ]);

    expect($normalized['type'])->toBe('hero');
    expect($normalized['content']['id'])->toBe([
        'eyebrow' => '',
        'title' => 'Judul',
        'subtitle' => '',
        'cta_label' => '',
    ]);
    expect($normalized['content']['en']['title'])->toBe('Title');
    expect($normalized['settings'])->toBe(['overlay' => 0.7, 'cta_route' => '']);
});

test('setting normalization stores scalar and translated values separately', function () {
    $scalar = SettingForm::normalize([
        'key' => 'whatsapp_number',
        'single_value' => '6281234567890',
        'value' => ['id' => 'ignored', 'en' => 'ignored'],
    ]);
    $translated = SettingForm::normalize([
        'key' => 'terms',
        'single_value' => 'ignored',
        'value' => ['id' => 'Syarat', 'en' => 'Terms'],
    ]);

    expect($scalar['value'])->toBe('6281234567890');
    expect($scalar)->not->toHaveKey('single_value');
    expect($translated['value'])->toBe(['id' => 'Syarat', 'en' => 'Terms']);
    expect($translated)->not->toHaveKey('single_value');
});

test('changing a page section flushes both the old and new page cache', function () {
    $section = PageSection::factory()->create(['page' => 'home']);

    Cache::put(PageSectionCache::key('home', 'id'), 'stale');
    Cache::put(PageSectionCache::key('about', 'id'), 'stale');

    $section->update(['page' => 'about']);

    expect(Cache::has(PageSectionCache::key('home', 'id')))->toBeFalse()
        ->and(Cache::has(PageSectionCache::key('about', 'id')))->toBeFalse();
});

test('saving editorial content flushes the cached public page', function () {
    Cache::put(PageSectionCache::key('home', 'id'), 'stale');

    Testimonial::factory()->create(['guest_name' => 'Tamu']);

    expect(Cache::has(PageSectionCache::key('home', 'id')))->toBeFalse();
});

test('media alt custom properties are used with a translated fallback', function () {
    $unit = Unit::factory()->create();

    $unit->addMediaFromString('cover')->usingFileName('cover.txt')->toMediaCollection('cover');
    $media = $unit->getFirstMedia('cover');
    $media->setCustomProperty('alt.id', 'Sampul');
    $media->save();

    expect(MediaAltFields::alt($unit, 'cover', 'Villa'))->toBe(['id' => 'Sampul', 'en' => 'Villa']);
});

test('featured villa sections keep their registered source and limit settings', function () {
    $normalized = PageSectionForm::normalize([
        'type' => 'featured_villas',
        'content' => ['id' => ['title' => 'Pilihan'], 'en' => ['title' => 'Picks']],
        'settings' => ['source' => 'latest', 'limit' => '4', 'unexpected' => 'ignored'],
    ]);

    expect($normalized['settings'])->toBe(['source' => 'latest', 'limit' => 4.0]);
});
