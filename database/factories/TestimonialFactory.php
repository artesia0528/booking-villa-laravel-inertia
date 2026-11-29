<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['id' => fake()->name(), 'en' => fake()->name()],
            'role' => ['id' => 'Tamu', 'en' => 'Guest'],
            'quote' => ['id' => 'Pengingalaman menginap yang menyenangkan.', 'en' => 'A wonderful stay.'],
            'rating' => 5,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
