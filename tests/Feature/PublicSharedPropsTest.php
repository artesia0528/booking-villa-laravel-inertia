<?php

use App\Models\Property;
use Inertia\Testing\AssertableInertia as Assert;

test('home shares only whitelisted public settings and site fallback', function () {
    config(['app.name' => 'Villa Uji']);

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('site.name', 'Villa Uji')
            ->where('settings.whatsapp_number', '6281234567890')
            ->where('settings.badge_savings', 'Hemat 15%')
            ->has('settings', 6)
            ->missing('settings.limit')
            ->where('booking.web_checkout_enabled', false)
            ->etc()
        );
});

test('site cache reflects property edits for name, phone, email, and address', function () {
    $property = Property::factory()->create([
        'is_active' => true,
        'sort_order' => 1,
        'name' => ['id' => 'Villa Awal', 'en' => 'Initial Villa'],
    ]);

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('site.name', 'Villa Awal'));

    $property->update([
        'name' => ['id' => 'Villa Baru', 'en' => 'Renamed Villa'],
        'phone' => '+621234567890',
        'email' => 'baru@example.com',
        'address' => 'Jl. Baru No. 1',
    ]);

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('site.name', 'Villa Baru')
            ->where('site.phone', '+621234567890')
            ->where('site.email', 'baru@example.com')
            ->where('site.address', 'Jl. Baru No. 1')
        );
});

test('the site property is the active one with the lowest sort order, then lowest id', function () {
    $older = Property::factory()->create(['is_active' => true, 'sort_order' => 1, 'name' => ['id' => 'Dahulu', 'en' => 'Older']]);
    $newer = Property::factory()->create(['is_active' => true, 'sort_order' => 1, 'name' => ['id' => 'Belakangan', 'en' => 'Newer']]);
    $top = Property::factory()->create(['is_active' => true, 'sort_order' => 0, 'name' => ['id' => 'Teratas', 'en' => 'Top']]);

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('site.name', 'Teratas'));

    $top->delete();

    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('site.name', 'Dahulu'));
});
