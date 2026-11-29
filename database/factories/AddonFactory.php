<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AddonPricingBasis;
use App\Models\Addon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Addon>
 */
class AddonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['id' => 'Sarapan', 'en' => 'Breakfast'],
            'description' => ['id' => 'Sarapan untuk dua orang', 'en' => 'Breakfast for two'],
            'price' => 25000,
            'pricing_basis' => AddonPricingBasis::PerBooking,
            'is_active' => true,
        ];
    }
}
