<?php

use App\Models\PageSection;
use Database\Seeders\PageSectionSeeder;

function homeHero(): PageSection
{
    return PageSection::query()
        ->where('page', 'home')
        ->where('key', 'hero')
        ->firstOrFail();
}

test('seeding twice does not duplicate the hero background media', function (): void {
    $this->seed(PageSectionSeeder::class);

    expect(homeHero()->getMedia('background'))->toHaveCount(1)
        ->and(PageSection::query()->where('page', 'home')->where('key', 'intro')->firstOrFail()->getMedia('images'))->toHaveCount(1);

    $this->seed(PageSectionSeeder::class);

    expect(homeHero()->refresh()->getMedia('background'))->toHaveCount(1)
        ->and(PageSection::query()->where('page', 'home')->where('key', 'intro')->firstOrFail()->getMedia('images'))->toHaveCount(1)
        ->and(PageSection::query()->where('page', 'home')->count())->toBe(7);
});

test('a hero background deleted by the admin is not re-attached by reseeding', function (): void {
    $this->seed(PageSectionSeeder::class);

    homeHero()->getMedia('background')->each->delete();

    $this->seed(PageSectionSeeder::class);

    expect(homeHero()->refresh()->getMedia('background'))->toHaveCount(0);
});

test('seeding preserves existing section content and order while adding the home sequence', function (): void {
    $hero = PageSection::factory()->create([
        'page' => 'home',
        'key' => 'hero',
        'type' => 'hero',
        'sort_order' => 77,
        'content' => ['id' => ['title' => 'Admin edit'], 'en' => ['title' => 'Admin edit']],
    ]);

    $this->seed(PageSectionSeeder::class);

    expect($hero->fresh()->sort_order)->toBe(77)
        ->and($hero->fresh()->getTranslation('content', 'id')['title'])->toBe('Admin edit');

    $newSections = PageSection::query()
        ->where('page', 'home')
        ->where('key', '!=', 'hero')
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    expect($newSections->pluck('key')->all())->toBe([
        'intro', 'featured', 'experience', 'gallery', 'testimonials', 'closing',
    ])
        ->and($newSections->pluck('sort_order')->all())->toBe([20, 30, 40, 50, 60, 70]);
});

test('fresh home seed sections use spaced order values', function (): void {
    $this->seed(PageSectionSeeder::class);

    $sections = PageSection::query()
        ->where('page', 'home')
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    expect($sections->pluck('key')->all())->toBe([
        'hero', 'intro', 'featured', 'experience', 'gallery', 'testimonials', 'closing',
    ])
        ->and($sections->pluck('sort_order')->all())->toBe([10, 20, 30, 40, 50, 60, 70]);
});
