<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('root redirects to the locale stored in session', function () {
    $response = $this->withSession(['locale' => 'en'])->get('/');

    $response->assertRedirect(route('home', ['locale' => 'en']));
});

test('root falls back to English when Accept-Language starts with en', function () {
    $response = $this->withHeader('Accept-Language', 'en-US,en;q=0.9')->get('/');

    $response->assertRedirect(route('home', ['locale' => 'en']));
});

test('unsupported locale returns not found', function () {
    $response = $this->get('/fr');

    $response->assertNotFound();
});

test('localized home shares the active locale', function (string $locale) {
    $response = $this->get('/'.$locale);

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('locale', $locale)
            ->etc()
        );
})->with([
    'Indonesian' => ['id'],
    'English' => ['en'],
]);

test('localized settings redirect keeps the locale', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/en/settings');

    $response->assertRedirect(route('profile.edit', ['locale' => 'en']));
});

test('logout returns to the localized home page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/en/logout');

    $response->assertRedirect(route('home', ['locale' => 'en']));

    $this->assertGuest();
});
