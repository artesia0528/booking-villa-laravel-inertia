<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\RateDayType;
use App\Models\RateRule;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RateRule>
 */
class RateRuleFactory extends Factory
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
            'start_date' => today()->subDay()->toDateString(),
            'end_date' => today()->addDays(30)->toDateString(),
            'day_type' => RateDayType::All,
            'price' => 2000000,
            'priority' => 0,
        ];
    }
}
