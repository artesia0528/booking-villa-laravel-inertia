<?php

use App\Enums\BookingStatus;
use App\Filament\Resources\BlockedDates\BlockedDateResource;
use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Resources\PageSections\PageSectionResource;
use App\Filament\Resources\Settings\SettingResource;
use App\Filament\Resources\Units\UnitResource;
use App\Filament\Widgets\BookingOperations;
use App\Filament\Widgets\RecentPayments;
use App\Filament\Widgets\RevenueBySource;
use App\Filament\Widgets\RevenueByUnit;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\RevenueOverview;
use App\Filament\Widgets\UpcomingBookings;
use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

function inertiaAssetVersion(): string
{
    return (string) (new HandleInertiaRequests(app()))->version(Request::create('/'));
}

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

test('admins are redirected to the admin panel after login even with an intended url', function () {
    $user = User::factory()->admin()->create();
    $intended = route('dashboard', [
        'locale' => 'id',
        'check_in' => '2026-12-10',
        'check_out' => '2026-12-13',
    ]);

    $this->get($intended)->assertRedirect(route('login'));

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('filament.admin.pages.dashboard'));
});

test('guests are redirected to their intended url after login', function () {
    $user = User::factory()->create();
    $intended = route('dashboard', [
        'locale' => 'id',
        'check_in' => '2026-12-10',
        'check_out' => '2026-12-13',
    ]);

    $this->get($intended)->assertRedirect(route('login'));

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect($intended);
});

test('guests without an intended url fall back to the public dashboard after login', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard', ['locale' => app()->getLocale()]));
});

test('admins visiting the public dashboard are redirected to the admin panel', function () {
    $user = User::factory()->admin()->create();

    $response = $this->actingAs($user)->get(route('dashboard', ['locale' => 'id']));

    $response->assertRedirect(route('filament.admin.pages.dashboard'));
});

test('staff can open the admin panel and land on the booking list', function () {
    $user = User::factory()->staff()->create();

    $this->actingAs($user)->get('/admin')->assertOk();
    $this->post(route('logout'));

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('filament.admin.resources.bookings.index'));
});

test('staff visiting the public dashboard are redirected to the booking list', function () {
    $user = User::factory()->staff()->create();

    $response = $this->actingAs($user)->get(route('dashboard', ['locale' => 'id']));

    $response->assertRedirect(route('filament.admin.resources.bookings.index'));
});

test('staff can manage bookings and blocked dates but cannot access financial or content resources', function () {
    $this->actingAs(User::factory()->staff()->create());

    expect(BookingResource::canViewAny())->toBeTrue()
        ->and(BookingResource::canCreate())->toBeTrue()
        ->and(BlockedDateResource::canViewAny())->toBeTrue()
        ->and(BlockedDateResource::canCreate())->toBeTrue()
        ->and(UnitResource::canViewAny())->toBeTrue()
        ->and(UnitResource::canCreate())->toBeFalse()
        ->and(SettingResource::canViewAny())->toBeFalse()
        ->and(PageSectionResource::canViewAny())->toBeFalse();
});

test('staff sees only operational widgets', function () {
    $this->actingAs(User::factory()->staff()->create());

    expect(RevenueOverview::canView())->toBeFalse()
        ->and(RevenueChart::canView())->toBeFalse()
        ->and(RevenueBySource::canView())->toBeFalse()
        ->and(RevenueByUnit::canView())->toBeFalse()
        ->and(RecentPayments::canView())->toBeFalse()
        ->and(BookingOperations::canView())->toBeTrue()
        ->and(UpcomingBookings::canView())->toBeTrue();
});

test('staff booking list hides financial columns', function () {
    $user = User::factory()->staff()->create();
    Booking::factory()->create([
        'status' => BookingStatus::Paid,
        'total' => 1234567,
        'paid_at' => now(),
    ]);

    $response = $this->actingAs($user)->get(route('filament.admin.resources.bookings.index'));

    $response->assertOk();
    $content = (string) $response->getContent();

    expect($content)->not->toContain('1.234.567');
});

test('admin login from an inertia request tells inertia to open the filament dashboard', function () {
    $user = User::factory()->admin()->create();

    $response = $this->withHeader('X-Inertia', 'true')->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertStatus(409)
        ->assertHeader('X-Inertia-Location', route('filament.admin.pages.dashboard'));
});

test('staff login from an inertia request tells inertia to open the booking list', function () {
    $user = User::factory()->staff()->create();

    $response = $this->withHeader('X-Inertia', 'true')->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertStatus(409)
        ->assertHeader('X-Inertia-Location', route('filament.admin.resources.bookings.index'));
});

test('admin visiting the public dashboard from an inertia request tells inertia to open the filament dashboard', function () {
    $user = User::factory()->admin()->create();

    $response = $this->actingAs($user)
        ->withHeader('X-Inertia', 'true')
        ->withHeader('X-Inertia-Version', inertiaAssetVersion())
        ->get(route('dashboard', ['locale' => 'id']));

    $response->assertStatus(409)
        ->assertHeader('X-Inertia-Location', route('filament.admin.pages.dashboard'));
});

test('staff visiting the public dashboard from an inertia request tells inertia to open the booking list', function () {
    $user = User::factory()->staff()->create();

    $response = $this->actingAs($user)
        ->withHeader('X-Inertia', 'true')
        ->withHeader('X-Inertia-Version', inertiaAssetVersion())
        ->get(route('dashboard', ['locale' => 'id']));

    $response->assertStatus(409)
        ->assertHeader('X-Inertia-Location', route('filament.admin.resources.bookings.index'));
});

test('visitors opening admin never get a url generation error', function () {
    $response = $this->get('/admin');

    expect($response->getStatusCode())->not->toBe(500);

    $response->assertRedirect(route('login', ['locale' => config('app.locale')]));
});

test('admin logout returns to the default locale login even from an english session', function () {
    $user = User::factory()->admin()->create();

    $response = $this->actingAs($user)
        ->withSession(['locale' => 'en'])
        ->post(route('filament.admin.auth.logout'));

    $response->assertRedirect(route('login', ['locale' => config('app.locale')]));
});
