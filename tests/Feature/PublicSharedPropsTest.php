<?php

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
