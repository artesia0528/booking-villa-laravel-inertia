<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'BK-'.fake()->unique()->numerify('########'),
            'unit_id' => Unit::factory(),
            'user_id' => null,
            'guest_name' => fake()->name(),
            'guest_email' => fake()->safeEmail(),
            'guest_phone' => fake()->phoneNumber(),
            'locale' => 'id',
            'check_in' => today()->toDateString(),
            'check_out' => today()->addDays(3)->toDateString(),
            'nights' => 3,
            'guests' => 2,
            'quantity' => 1,
            'source' => BookingSource::Web,
            'status' => BookingStatus::Pending,
            'subtotal' => 4500000,
            'extra_guest_total' => 0,
            'cleaning_fee' => 0,
            'addons_total' => 0,
            'discount' => 0,
            'total' => 4500000,
            'expires_at' => now()->addMinutes(30),
            'paid_at' => null,
            'cancelled_at' => null,
            'idempotency_key' => null,
            'notes' => null,
        ];
    }
}
