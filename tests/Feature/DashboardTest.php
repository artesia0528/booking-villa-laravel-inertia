<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));

    $response->assertRedirect(route('login'));
});

test('the dashboard renders a minimal placeholder without public data props', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->missing('sections')
            ->missing('villas')
            ->missing('testimonials')
            ->etc()
        );
});
