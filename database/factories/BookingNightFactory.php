<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingNight>
 */
class BookingNightFactory extends Factory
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
            'unit_id' => Unit::factory(),
            'night' => today()->addDays(fake()->unique()->numberBetween(1, 3650))->toDateString(),
            'slot' => 1,
        ];
    }
}
