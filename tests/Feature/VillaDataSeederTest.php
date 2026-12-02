<?php

declare(strict_types=1);

use App\Models\Addon;
use App\Models\Amenity;
use App\Models\BlockedDate;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\PageSection;
use App\Models\Property;
use App\Models\RateRule;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\Unit;
use App\Models\UnitCalendar;
use App\Models\UnitRoom;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

$counts = function (): array {
    return [
        'properties' => Property::count(),
        'units' => Unit::count(),
        'rate_rules' => RateRule::count(),
        'unit_rooms' => UnitRoom::count(),
        'amenities' => Amenity::count(),
        'amenity_unit' => DB::table('amenity_unit')->count(),
        'addons' => Addon::count(),
        'unit_calendars' => UnitCalendar::count(),
        'gallery_items' => GalleryItem::count(),
        'settings' => Setting::count(),
        'page_sections' => PageSection::count(),
        'testimonials' => Testimonial::count(),
        'faqs' => Faq::count(),
        'media' => Media::count(),
    ];
};

test('seeded villa and content data is complete and bilingual', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Property::count())->toBe(1)
        ->and(Unit::count())->toBe(3)
        ->and(RateRule::count())->toBe(6)
        ->and(UnitRoom::count())->toBe(3)
        ->and(Amenity::count())->toBe(5)
        ->and(DB::table('amenity_unit')->count())->toBe(15)
        ->and(Addon::count())->toBe(3)
        ->and(UnitCalendar::count())->toBe(3)
        ->and(GalleryItem::count())->toBe(3)
        ->and(Setting::count())->toBe(7)
        ->and(PageSection::count())->toBe(15)
        ->and(Testimonial::count())->toBe(2)
        ->and(Faq::count())->toBe(3)
        ->and(Media::count())->toBe(11)
        ->and(BlockedDate::count())->toBe(0);

    $villa = Unit::where('slug', 'villa-pantai')->firstOrFail();

    expect($villa->getTranslation('name', 'id'))->toBe('Villa Pantai')
        ->and($villa->getTranslation('name', 'en'))->toBe('Beach Villa')
        ->and($villa->getMedia('cover')->count())->toBe(1)
        ->and($villa->getMedia('gallery')->count())->toBe(1);

    $whatsappMessage = Setting::where('key', 'whatsapp_message')->firstOrFail();
    $hero = PageSection::where('page', 'home')->where('key', 'hero')->firstOrFail();

    expect($whatsappMessage->value['en'])->toBe('Hi, I am interested in {{unit}} for {{dates}}.')
        ->and($hero->getTranslation('content', 'id')['title'])->toBe('Menginap lebih dekat dengan laut')
        ->and($hero->getTranslation('content', 'en')['title'])->toBe('Stay closer to the sea')
        ->and(Setting::where('key', 'whatsapp_number')->value('value'))->toBe('6281234567890');
});

test('seeding twice does not duplicate data or overwrite content', function () use ($counts) {
    $this->seed(DatabaseSeeder::class);

    $setting = Setting::where('key', 'badge_savings')->firstOrFail();
    $setting->update(['value' => ['id' => 'Suntingan admin', 'en' => 'Admin edit']]);

    $firstCounts = $counts();

    $this->seed(DatabaseSeeder::class);

    expect($counts())->toBe($firstCounts)
        ->and(Setting::where('key', 'badge_savings')->firstOrFail()->value)
        ->toBe(['id' => 'Suntingan admin', 'en' => 'Admin edit']);
});
