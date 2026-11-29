<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Unit;
use App\Models\UnitCalendar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UnitCalendar>
 */
class UnitCalendarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'unit_id' => Unit::factory(),
            'provider' => 'airbnb',
            'url' => fake()->url(),
            'last_synced_at' => now(),
            'last_error' => null,
        ];
    }
}
