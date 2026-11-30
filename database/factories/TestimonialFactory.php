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
            'unit_id' => null,
            'guest_name' => fake()->name(),
            'guest_origin' => null,
            'stayed_at' => null,
            'role' => ['id' => 'Tamu', 'en' => 'Guest'],
            'quote' => ['id' => 'Pengingalaman menginap yang menyenangkan.', 'en' => 'A wonderful stay.'],
            'rating' => 5,
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }
}
