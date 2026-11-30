<?php

declare(strict_types=1);

use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\PageSection;
use App\Models\Payment;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Schema;

test('required indexes exist on financial and availability tables', function () {
    expect(array_column(Schema::getIndexes('bookings'), 'name'))
        ->toContain(
            'bookings_unit_id_check_in_check_out_index',
            'bookings_status_expires_at_index',
            'bookings_source_status_index',
            'bookings_status_check_in_index',
            'bookings_status_check_out_index',
            'bookings_status_paid_at_index',
        )
        ->and(array_column(Schema::getIndexes('payments'), 'name'))
        ->toContain('payments_paid_at_index', 'payments_status_type_paid_at_index')
        ->and(array_column(Schema::getIndexes('booking_nights'), 'name'))
        ->toContain('booking_nights_unit_id_night_slot_unique', 'booking_nights_night_index')
        ->and(array_column(Schema::getIndexes('blocked_dates'), 'name'))
        ->toContain('blocked_dates_unit_id_start_date_end_date_index')
        ->and(array_column(Schema::getIndexes('rate_rules'), 'name'))
        ->toContain('rate_rules_unit_id_start_date_end_date_index');
});

test('cms content tables carry the new editorial columns', function () {
    expect(Schema::hasColumns('testimonials', ['unit_id', 'guest_name', 'guest_origin', 'stayed_at', 'is_featured']))->toBeTrue()
        ->and(Schema::hasColumns('faqs', ['unit_id', 'category']))->toBeTrue()
        ->and(Schema::hasColumns('gallery_items', ['unit_id']))->toBeTrue()
        ->and(Schema::hasColumn('testimonials', 'name'))->toBeFalse();
});

test('unique constraints protect identity and double booking keys', function () {
    $unit = Unit::factory()->create();
    $booking = Booking::factory()->create(['code' => 'BK-TEST-0001']);

    expect(fn () => Unit::factory()->create(['slug' => $unit->slug]))
        ->toThrow(UniqueConstraintViolationException::class);

    expect(fn () => Booking::factory()->create(['code' => 'BK-TEST-0001']))
        ->toThrow(UniqueConstraintViolationException::class);

    BookingNight::factory()->create([
        'unit_id' => $unit->id,
        'night' => '2026-12-10',
        'slot' => 1,
    ]);

    expect(fn () => BookingNight::factory()->create([
        'unit_id' => $unit->id,
        'night' => '2026-12-10',
        'slot' => 1,
    ]))->toThrow(UniqueConstraintViolationException::class);

    $payment = Payment::factory()->create([
        'booking_id' => $booking->id,
        'reference' => 'xendit-duplicate-test',
    ]);

    expect(fn () => Payment::factory()->create([
        'booking_id' => $booking->id,
        'type' => $payment->type,
        'provider' => $payment->provider,
        'reference' => 'xendit-duplicate-test',
    ]))->toThrow(UniqueConstraintViolationException::class);

    PageSection::factory()->create(['page' => 'home', 'key' => 'hero']);

    expect(fn () => PageSection::factory()->create(['page' => 'home', 'key' => 'hero']))
        ->toThrow(UniqueConstraintViolationException::class);
});

test('financial foreign keys restrict deletes while user and nights follow their rules', function () {
    $unit = Unit::factory()->create();
    $user = User::factory()->create();
    $booking = Booking::factory()->create([
        'unit_id' => $unit->id,
        'user_id' => $user->id,
    ]);

    $user->delete();

    expect($booking->refresh()->user_id)->toBeNull();

    $payment = Payment::factory()->create(['booking_id' => $booking->id]);

    expect(fn () => $booking->forceDelete())->toThrow(QueryException::class)
        ->and(fn () => Unit::whereKey($unit->id)->forceDelete())->toThrow(QueryException::class);

    $payment->forceDelete();
    $night = BookingNight::factory()->create([
        'booking_id' => $booking->id,
        'unit_id' => $unit->id,
        'night' => '2026-12-12',
    ]);

    $booking->forceDelete();

    expect(BookingNight::whereKey($night->id)->exists())->toBeFalse();
});

test('unit deletion is soft', function () {
    $unit = Unit::factory()->create();

    $unit->delete();

    expect(Unit::withTrashed()->find($unit->id))->not->toBeNull()
        ->and(Unit::withTrashed()->find($unit->id)->trashed())->toBeTrue();
});
