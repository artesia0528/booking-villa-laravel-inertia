<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\UnitType;
use App\Models\Property;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Unit>
 */
class UnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'parent_id' => null,
            'type' => UnitType::Villa,
            'slug' => fake()->unique()->slug(),
            'name' => ['id' => 'Villa '.fake()->word(), 'en' => 'Villa '.fake()->word()],
            'summary' => ['id' => 'Tempat menginap yang nyaman', 'en' => 'A comfortable place to stay'],
            'description' => ['id' => 'Villa dengan fasilitas lengkap.', 'en' => 'A villa with complete facilities.'],
            'quantity' => 1,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'max_guests' => 4,
            'base_guests' => 2,
            'min_stay' => 1,
            'max_stay' => null,
            'base_price' => 1500000,
            'extra_guest_fee' => 0,
            'cleaning_fee' => 0,
            'check_in_time' => '14:00:00',
            'check_out_time' => '11:00:00',
            'allow_web_booking' => true,
            'allow_whatsapp' => true,
            'external_platform' => null,
            'external_url' => null,
            'ical_import_url' => null,
            'ical_export_token' => fake()->unique()->uuid(),
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }
}
