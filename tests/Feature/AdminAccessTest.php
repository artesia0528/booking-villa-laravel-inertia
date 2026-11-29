<?php

use App\Models\User;

test('visitors are redirected to login when opening admin', function () {
    $response = $this->get('/admin');

    $response->assertRedirect(route('login'));
});

test('guest users cannot open the admin panel', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/admin');

    $response->assertForbidden();
});

test('admins can open the admin panel', function () {
    $user = User::factory()->admin()->create();

    $response = $this->actingAs($user)->get('/admin');

    $response->assertOk();
});
