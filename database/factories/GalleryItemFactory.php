<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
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
            'category' => 'villas',
            'caption' => ['id' => 'Tampak depan villa', 'en' => 'Front view of the villa'],
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
