<?php

use App\Filament\Resources\Properties\PropertyResource;
use App\Models\Property;
use App\Models\User;

test('admins can create the first property only', function () {
    $this->actingAs(User::factory()->admin()->create());

    expect(PropertyResource::canCreate())->toBeTrue();

    Property::factory()->create();

    expect(PropertyResource::canCreate())->toBeFalse();
});

test('staff can never create properties', function () {
    $this->actingAs(User::factory()->staff()->create());

    expect(PropertyResource::canCreate())->toBeFalse();
});

test('the properties list hides the create action and explains the single property limit', function () {
    Property::factory()->create();
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get('/admin/properties')->assertOk();

    expect($response->getContent())->not->toContain('properties/create')
        ->toContain(__('admin.resources.properties_single_limit'));
});

test('the create page stays accessible while no property exists', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(PropertyResource::getUrl('create'))->assertOk();
});

test('direct access to the create page is forbidden once a property exists', function () {
    Property::factory()->create();
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('filament.admin.resources.properties.create'))->assertForbidden();
});
