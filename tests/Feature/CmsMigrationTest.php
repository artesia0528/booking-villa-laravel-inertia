<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('cms migration preserves existing content and translates legacy testimonial names', function () {
    $this->artisan('migrate:rollback', ['--step' => 2])->assertSuccessful();

    DB::table('testimonials')->insert([
        'name' => Json::encode(['id' => 'Nama Lama', 'en' => 'Old Name']),
        'role' => Json::encode(['id' => 'Tamu', 'en' => 'Guest']),
        'quote' => Json::encode(['id' => 'Kutipan', 'en' => 'Quote']),
        'rating' => 5,
        'is_active' => true,
        'sort_order' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    foreach ([
        ['home', 'featured', 'cards'],
        ['home', 'testimonials', 'cards'],
        ['faq', 'intro', 'faq'],
        ['legal', 'terms', 'text'],
        ['legal', 'privacy', 'text'],
        ['legal', 'cancellation', 'text'],
    ] as [$page, $key, $type]) {
        DB::table('page_sections')->insert([
            'page' => $page,
            'key' => $key,
            'type' => $type,
            'content' => Json::encode([]),
            'settings' => Json::encode([]),
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    $this->artisan('migrate')->assertSuccessful();

    expect(DB::table('testimonials')->value('guest_name'))->toBe('Nama Lama')
        ->and(Schema::hasColumn('testimonials', 'name'))->toBeFalse()
        ->and(DB::table('page_sections')->where('page', 'home')->where('key', 'featured')->value('type'))->toBe('featured_villas')
        ->and(DB::table('page_sections')->where('page', 'home')->where('key', 'testimonials')->value('type'))->toBe('testimonials')
        ->and(DB::table('page_sections')->where('page', 'faq')->where('key', 'intro')->value('type'))->toBe('faq_list')
        ->and(DB::table('page_sections')->where('key', 'terms')->value('page'))->toBe('legal-terms')
        ->and(DB::table('page_sections')->where('key', 'privacy')->value('page'))->toBe('legal-privacy')
        ->and(DB::table('page_sections')->where('key', 'cancellation')->value('page'))->toBe('legal-cancellation');
});
