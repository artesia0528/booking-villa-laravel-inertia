<?php

use App\Filament\Resources\PageSections\Schemas\PageSectionForm;
use App\Filament\Resources\Settings\Schemas\SettingForm;
use App\Models\PageSection;
use App\Models\Setting;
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

    expect(PageSection::query()->count())->toBe(15);
    expect($section->getTranslation('content', 'en')['title'])->toBe('Stay closer to the sea');
    expect($section->getTranslation('content', 'id')['title'])->toBe('Menginap lebih dekat dengan laut')
        ->and(PageSection::query()->where('page', 'legal-terms')->exists())->toBeTrue()
        ->and(PageSection::query()->where('page', 'legal-privacy')->exists())->toBeTrue()
        ->and(PageSection::query()->where('page', 'legal-cancellation')->exists())->toBeTrue()
        ->and(PageSection::query()->where('page', 'legal')->exists())->toBeFalse();
});

test('saving a page section invalidates cached public content', function () {
    $section = PageSection::factory()->create(['page' => 'home']);
    $oldKey = PageSectionCache::key('home', 'id');

    Cache::put($oldKey, 'stale');

    $section->update(['sort_order' => 5]);
    $newKey = PageSectionCache::key('home', 'id');

    expect($newKey)->not->toBe($oldKey)
        ->and(Cache::has($newKey))->toBeFalse();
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

test('experience cards keep bilingual copy and optional navigation targets', function () {
    $normalized = PageSectionForm::normalize([
        'type' => 'cards',
        'content' => [
            'id' => ['card_1_title' => 'Ruang berkumpul', 'card_4_body' => 'Lihat detail ruang.'],
            'en' => ['card_1_title' => 'Shared spaces', 'card_4_body' => 'View the space details.'],
        ],
        'settings' => ['card_2_target' => 'story', 'card_4_target' => 'gallery', 'unexpected' => 'drop'],
    ]);

    expect($normalized['content']['id']['card_1_title'])->toBe('Ruang berkumpul')
        ->and($normalized['content']['en']['card_4_body'])->toBe('View the space details.')
        ->and($normalized['settings'])->toBe(['card_2_target' => 'story', 'card_4_target' => 'gallery']);
});

test('setting normalization stores scalar and translated values separately', function () {
    $scalar = SettingForm::normalize([
        'key' => 'whatsapp_number',
        'single_value' => '6281234567890',
        'value' => ['id' => 'ignored', 'en' => 'ignored'],
    ]);
    $translated = SettingForm::normalize([
        'key' => 'badge_savings',
        'single_value' => 'ignored',
        'value' => ['id' => 'Syarat', 'en' => 'Terms'],
    ]);

    expect($scalar['value'])->toBe('6281234567890');
    expect($scalar)->not->toHaveKey('single_value');
    expect($translated['value'])->toBe(['id' => 'Syarat', 'en' => 'Terms']);
    expect($translated)->not->toHaveKey('single_value');
});

test('changing a page section invalidates every cached public page', function () {
    $section = PageSection::factory()->create(['page' => 'home']);
    $oldKey = PageSectionCache::key('home', 'id');

    Cache::put($oldKey, 'stale');
    Cache::put(PageSectionCache::key('about', 'id'), 'stale');

    $section->update(['page' => 'about']);
    $newKey = PageSectionCache::key('home', 'id');

    expect($newKey)->not->toBe($oldKey)
        ->and(Cache::has($newKey))->toBeFalse();
});

test('saving editorial content invalidates the cached public page', function () {
    $oldKey = PageSectionCache::key('home', 'id');

    Cache::put($oldKey, 'stale');

    Testimonial::factory()->create(['guest_name' => 'Tamu']);
    $newKey = PageSectionCache::key('home', 'id');

    expect($newKey)->not->toBe($oldKey)
        ->and(Cache::has($newKey))->toBeFalse();
});

test('saving a setting invalidates the cached public page', function () {
    $oldKey = PageSectionCache::key('home', 'id');

    Cache::put($oldKey, 'stale');

    Setting::factory()->create();
    $newKey = PageSectionCache::key('home', 'id');

    expect($newKey)->not->toBe($oldKey)
        ->and(Cache::has($newKey))->toBeFalse();
});

test('saving media invalidates the cached public page', function () {
    $unit = Unit::factory()->create();
    $oldKey = PageSectionCache::key('home', 'id');

    Cache::put($oldKey, 'stale');

    $unit->addMediaFromString('cover')->usingFileName('cover.txt')->toMediaCollection('cover');
    $newKey = PageSectionCache::key('home', 'id');

    expect($newKey)->not->toBe($oldKey)
        ->and(Cache::has($newKey))->toBeFalse();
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
