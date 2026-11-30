<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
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
            'category' => null,
            'question' => ['id' => 'Jam berapa check-in?', 'en' => 'What time is check-in?'],
            'answer' => ['id' => 'Check-in mulai pukul 14.00.', 'en' => 'Check-in starts at 2 PM.'],
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
