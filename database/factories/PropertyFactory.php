<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['id' => 'Villa '.fake()->unique()->word(), 'en' => 'Villa '.fake()->word()],
            'tagline' => ['id' => 'Liburan yang tenang', 'en' => 'A peaceful getaway'],
            'slug' => fake()->unique()->slug(),
            'address' => fake()->address(),
            'city' => fake()->city(),
            'lat' => fake()->latitude(),
            'lng' => fake()->longitude(),
            'phone' => fake()->phoneNumber(),
            'whatsapp_number' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
