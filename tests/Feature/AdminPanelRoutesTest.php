<?php

use App\Models\User;

test('admins open the admin resource pages', function (string $path) {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get($path);

    $response->assertOk();
})->with([
    'properties' => '/admin/properties',
    'units' => '/admin/units',
    'rate rules' => '/admin/rate-rules',
    'addons' => '/admin/addons',
    'amenities' => '/admin/amenities',
    'bookings' => '/admin/bookings',
    'blocked dates' => '/admin/blocked-dates',
    'page sections' => '/admin/page-sections',
    'settings' => '/admin/settings',
    'faqs' => '/admin/faqs',
    'testimonials' => '/admin/testimonials',
    'gallery items' => '/admin/gallery-items',
    'content home' => '/admin/content/home',
    'content legal' => '/admin/content/legal-terms',
]);

test('guest users cannot open admin resource pages', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/admin/page-sections');

    $response->assertForbidden();
});

test('admins receive a not found response for an unregistered content page', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/admin/content/unknown');

    $response->assertNotFound();
});

test('the unit form does not expose the parent unit selector', function () {
    $source = (string) file_get_contents(app_path('Filament/Resources/Units/Schemas/UnitForm.php'));

    expect($source)->not->toContain("make('parent_id')");
});

test('admins open the page section create form', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/admin/page-sections/create');

    $response->assertOk();
});
