<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PageSectionType;
use App\Models\PageSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageSection>
 */
class PageSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'page' => 'home',
            'key' => fake()->unique()->slug(2),
            'type' => PageSectionType::Text,
            'content' => [
                'id' => ['title' => 'Judul section', 'body' => 'Isi section'],
                'en' => ['title' => 'Section title', 'body' => 'Section body'],
            ],
            'settings' => [],
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
