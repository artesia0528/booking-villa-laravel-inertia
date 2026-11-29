<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AddonPricingBasis;
use App\Models\Addon;
use App\Models\Booking;
use App\Models\BookingAddon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingAddon>
 */
class BookingAddonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'addon_id' => Addon::factory(),
            'name' => ['id' => 'Sarapan', 'en' => 'Breakfast'],
            'pricing_basis' => AddonPricingBasis::PerBooking,
            'unit_price' => 25000,
            'quantity' => 1,
            'total' => 25000,
        ];
    }
}
