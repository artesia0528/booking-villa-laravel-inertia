<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\AddonPricingBasis;
use App\Enums\RateDayType;
use App\Enums\UnitType;
use App\Models\Addon;
use App\Models\Amenity;
use App\Models\GalleryItem;
use App\Models\Property;
use App\Models\RateRule;
use App\Models\Unit;
use App\Models\UnitCalendar;
use App\Models\UnitRoom;
use App\Support\MediaConversions;
use Illuminate\Database\Seeder;
use Spatie\MediaLibrary\HasMedia;

class VillaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MediaConversions::withoutQueue(function (): void {
            $this->seedAll();
        });
    }

    private function seedAll(): void
    {
        $property = Property::firstOrCreate([
            'slug' => 'pantai-sari-retreat',
        ], [
            'name' => ['id' => 'Pantai Sari Retreat', 'en' => 'Pantai Sari Retreat'],
            'tagline' => ['id' => 'Tenang, hangat, dan dekat dengan laut.', 'en' => 'Calm, warm, and close to the sea.'],
            'address' => 'Jl. Pantai Sari No. 8',
            'city' => 'Bali',
            'lat' => -8.409518,
            'lng' => 115.188919,
            'phone' => '+623612345678',
            'whatsapp_number' => '6281234567890',
            'email' => 'stay@pantaisari.test',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $unitDefinitions = [
            [
                'slug' => 'villa-pantai',
                'type' => UnitType::Villa,
                'name' => ['id' => 'Villa Pantai', 'en' => 'Beach Villa'],
                'summary' => ['id' => 'Villa lengkap untuk liburan keluarga.', 'en' => 'A complete villa for a family holiday.'],
                'description' => ['id' => 'Tiga kamar, kolam renang pribadi, dan dapur lengkap.', 'en' => 'Three bedrooms, a private pool, and a full kitchen.'],
                'bedrooms' => 3,
                'bathrooms' => 3,
                'max_guests' => 6,
                'base_guests' => 4,
                'base_price' => 1800000,
                'extra_guest_fee' => 250000,
                'cleaning_fee' => 350000,
                'ical_export_token' => 'export-villa-pantai-2026',
                'sort_order' => 1,
                'placeholder' => 'villa-pantai.jpg',
            ],
            [
                'slug' => 'kamar-taman',
                'type' => UnitType::Room,
                'name' => ['id' => 'Kamar Taman', 'en' => 'Garden Room'],
                'summary' => ['id' => 'Kamar tenang dengan akses ke taman.', 'en' => 'A quiet room with garden access.'],
                'description' => ['id' => 'Cocok untuk pasangan yang ingin istirahat.', 'en' => 'Ideal for couples who want to rest.'],
                'bedrooms' => 1,
                'bathrooms' => 1,
                'max_guests' => 2,
                'base_guests' => 2,
                'base_price' => 650000,
                'extra_guest_fee' => 0,
                'cleaning_fee' => 100000,
                'ical_export_token' => 'export-kamar-taman-2026',
                'sort_order' => 2,
                'placeholder' => 'kamar-taman.jpg',
            ],
            [
                'slug' => 'bungalow-keren',
                'type' => UnitType::Bungalow,
                'name' => ['id' => 'Bungalow Kenangan', 'en' => 'Memory Bungalow'],
                'summary' => ['id' => 'Bungalow kecil dengan nuansa tropis.', 'en' => 'A small bungalow with a tropical feel.'],
                'description' => ['id' => 'Teras pribadi dan pemandangan kebun.', 'en' => 'A private terrace and garden views.'],
                'bedrooms' => 1,
                'bathrooms' => 1,
                'max_guests' => 3,
                'base_guests' => 2,
                'base_price' => 950000,
                'extra_guest_fee' => 150000,
                'cleaning_fee' => 150000,
                'ical_export_token' => 'export-bungalow-keren-2026',
                'sort_order' => 3,
                'placeholder' => 'bungalow.jpg',
            ],
        ];

        $units = [];

        foreach ($unitDefinitions as $definition) {
            $placeholder = $definition['placeholder'];
            unset($definition['placeholder']);

            $unit = Unit::firstOrCreate([
                'slug' => $definition['slug'],
            ], [
                ...$definition,
                'property_id' => $property->id,
                'parent_id' => null,
                'quantity' => 1,
                'min_stay' => 1,
                'max_stay' => 30,
                'check_in_time' => '14:00:00',
                'check_out_time' => '11:00:00',
                'allow_web_booking' => true,
                'allow_whatsapp' => true,
                'external_platform' => null,
                'external_url' => null,
                'ical_import_url' => null,
                'is_active' => true,
                'is_featured' => $definition['slug'] === 'villa-pantai',
            ]);

            $units[] = $unit;
            $this->seedRateRules($unit);
            $this->seedRooms($unit);
            $this->attachPlaceholder($unit, 'cover', $placeholder);
            $this->attachPlaceholder($unit, 'gallery', $placeholder);
        }

        $this->seedAmenities($units);
        $this->seedAddons();

        foreach ($units as $unit) {
            UnitCalendar::firstOrCreate([
                'unit_id' => $unit->id,
                'provider' => 'airbnb',
            ], [
                'url' => 'https://example.test/ical/'.$unit->slug.'.ics',
            ]);
        }

        $this->seedGallery();
    }

    /**
     * Seed weekend and peak-season rate rules for a unit.
     */
    private function seedRateRules(Unit $unit): void
    {
        $weekendPrice = intdiv($unit->base_price * 115, 100);
        $seasonPrice = intdiv($unit->base_price * 130, 100);

        $this->firstOrCreateRateRule(
            $unit,
            '2026-01-01',
            '2026-12-31',
            RateDayType::Weekend,
            5,
            $weekendPrice,
        );

        $this->firstOrCreateRateRule(
            $unit,
            '2026-12-01',
            '2026-12-31',
            RateDayType::All,
            10,
            $seasonPrice,
        );
    }

    private function firstOrCreateRateRule(
        Unit $unit,
        string $startDate,
        string $endDate,
        RateDayType $dayType,
        int $priority,
        int $price,
    ): void {
        $rule = RateRule::query()
            ->where('unit_id', $unit->id)
            ->whereDate('start_date', $startDate)
            ->whereDate('end_date', $endDate)
            ->where('day_type', $dayType)
            ->where('priority', $priority)
            ->first();

        if ($rule === null) {
            RateRule::create([
                'unit_id' => $unit->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'day_type' => $dayType,
                'priority' => $priority,
                'price' => $price,
            ]);
        }
    }

    private function seedRooms(Unit $unit): void
    {
        UnitRoom::firstOrCreate([
            'unit_id' => $unit->id,
            'name->id' => 'Kamar Utama',
        ], [
            'name' => ['id' => 'Kamar Utama', 'en' => 'Main Bedroom'],
            'bed_type' => 'king',
            'sort_order' => 1,
        ]);
    }

    /**
     * @param  list<Unit>  $units
     */
    private function seedAmenities(array $units): void
    {
        $amenities = [
            ['key' => 'wifi', 'icon' => 'wifi', 'name' => ['id' => 'Wi-Fi', 'en' => 'Wi-Fi']],
            ['key' => 'private_pool', 'icon' => 'waves', 'name' => ['id' => 'Kolam renang pribadi', 'en' => 'Private pool']],
            ['key' => 'kitchen', 'icon' => 'chef-hat', 'name' => ['id' => 'Dapur lengkap', 'en' => 'Full kitchen']],
            ['key' => 'air_conditioning', 'icon' => 'wind', 'name' => ['id' => 'AC', 'en' => 'Air conditioning']],
            ['key' => 'parking', 'icon' => 'car', 'name' => ['id' => 'Parkir', 'en' => 'Parking']],
        ];

        foreach ($amenities as $definition) {
            $amenity = Amenity::firstOrCreate([
                'key' => $definition['key'],
            ], [
                'icon' => $definition['icon'],
                'name' => $definition['name'],
            ]);

            foreach ($units as $unit) {
                $unit->amenities()->syncWithoutDetaching([$amenity->id]);
            }
        }
    }

    private function seedAddons(): void
    {
        $addons = [
            [
                'name' => ['id' => 'Sarapan harian', 'en' => 'Daily breakfast'],
                'description' => ['id' => 'Sarapan untuk dua orang.', 'en' => 'Breakfast for two people.'],
                'price' => 120000,
                'pricing_basis' => AddonPricingBasis::PerBooking,
            ],
            [
                'name' => ['id' => 'Antar-jemput bandara', 'en' => 'Airport transfer'],
                'description' => ['id' => 'Satu kali perjalanan per malam menginap.', 'en' => 'One trip per night stayed.'],
                'price' => 250000,
                'pricing_basis' => AddonPricingBasis::PerNight,
            ],
            [
                'name' => ['id' => 'Snack selamat datang', 'en' => 'Welcome snack'],
                'description' => ['id' => 'Diberikan sekali per tamu.', 'en' => 'Provided once per guest.'],
                'price' => 25000,
                'pricing_basis' => AddonPricingBasis::PerGuest,
            ],
        ];

        foreach ($addons as $definition) {
            Addon::firstOrCreate([
                'name->id' => $definition['name']['id'],
            ], [
                ...$definition,
                'is_active' => true,
            ]);
        }
    }

    private function seedGallery(): void
    {
        $items = [
            ['caption' => ['id' => 'Kolam renang di pagi hari', 'en' => 'The pool in the morning'], 'placeholder' => 'villa-pantai.jpg'],
            ['caption' => ['id' => 'Teras yang teduh', 'en' => 'A shaded terrace'], 'placeholder' => 'kamar-taman.jpg'],
            ['caption' => ['id' => 'Sudut tropis', 'en' => 'A tropical corner'], 'placeholder' => 'bungalow.jpg'],
        ];

        foreach ($items as $index => $definition) {
            $galleryItem = GalleryItem::firstOrCreate([
                'category' => 'villas',
                'caption->id' => $definition['caption']['id'],
            ], [
                'caption' => $definition['caption'],
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);

            $this->attachPlaceholder($galleryItem, 'gallery', $definition['placeholder']);
        }
    }

    private function attachPlaceholder(HasMedia $model, string $collection, string $filename): void
    {
        if ($model->getMedia($collection)->isNotEmpty()) {
            return;
        }

        $model->addMedia(__DIR__.'/placeholders/'.$filename)
            ->preservingOriginal()
            ->toMediaCollection($collection);
    }
}
