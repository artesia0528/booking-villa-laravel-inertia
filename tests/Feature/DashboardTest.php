<?php

use App\Models\PageSection;
use App\Models\Testimonial;
use App\Models\Unit;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('the dashboard shows translated villa content for the active locale', function (string $locale, string $heroTitle, string $villaName, string $quote) {
    $user = User::factory()->create();

    PageSection::factory()->create([
        'page' => 'home',
        'key' => 'hero',
        'sort_order' => 1,
        'content' => [
            'id' => ['title' => 'Judul hero', 'subtitle' => 'Ringkasan hero'],
            'en' => ['title' => 'Hero title', 'subtitle' => 'Hero subtitle'],
        ],
    ]);
    PageSection::factory()->create([
        'page' => 'home',
        'key' => 'featured',
        'sort_order' => 2,
        'content' => [
            'id' => ['title' => 'Pilihan kami'],
            'en' => ['title' => 'Our picks'],
        ],
    ]);
    Unit::factory()->create([
        'is_active' => true,
        'sort_order' => 1,
        'base_price' => 1234567,
        'name' => ['id' => 'Villa Uji', 'en' => 'Test Villa'],
        'summary' => ['id' => 'Ringkasan villa', 'en' => 'Villa summary'],
    ]);
    Testimonial::factory()->create([
        'quote' => ['id' => 'Cerita tamu', 'en' => 'Guest story'],
    ]);

    $response = $this->actingAs($user)->get(route('dashboard', ['locale' => $locale]));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('sections.0.key', 'hero')
            ->where('sections.0.content.title', $heroTitle)
            ->where('villas.0.name', $villaName)
            ->where('villas.0.base_price', 1234567)
            ->where('testimonials.0.quote', $quote)
            ->etc()
        );
})->with([
    'Indonesian' => ['id', 'Judul hero', 'Villa Uji', 'Cerita tamu'],
    'English' => ['en', 'Hero title', 'Test Villa', 'Guest story'],
]);
