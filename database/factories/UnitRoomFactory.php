<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Unit;
use App\Models\UnitRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UnitRoom>
 */
class UnitRoomFactory extends Factory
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
            'name' => ['id' => 'Kamar Utama', 'en' => 'Main Bedroom'],
            'bed_type' => 'King',
            'sort_order' => 0,
        ];
    }
}
