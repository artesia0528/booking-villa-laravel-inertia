<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Actions\CreateBooking;
use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Unit;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;

final class DemoBookingSeeder extends Seeder
{
    public function __construct(private CreateBooking $createBooking) {}

    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->warn('DemoBookingSeeder only runs in the local environment.');

            return;
        }

        $units = Unit::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->limit(2)
            ->get();

        if ($units->isEmpty()) {
            $this->command?->warn('Seed base villa content before running DemoBookingSeeder.');

            return;
        }

        $firstUnit = $units->first();
        $secondUnit = $units->get(1) ?? $firstUnit;
        $today = today(config('booking.timezone'));

        $paidBooking = $this->booking(
            key: 'demo-paid-web',
            unit: $firstUnit,
            checkIn: $today->copy()->subDays(25),
            checkOut: $today->copy()->subDays(22),
            source: BookingSource::Manual,
        );
        $paidAt = CarbonImmutable::parse($today->copy()->subDay()->toDateString().' 23:30:00', config('booking.timezone'));
        $this->payment($paidBooking, PaymentType::Payment, 'demo-payment-paid-web', $paidBooking->total, $paidAt);
        $this->payment($paidBooking, PaymentType::Refund, 'demo-refund-paid-web', intdiv($paidBooking->total, 10), $paidAt->addMinutes(5));
        $paidBooking->refresh()->markAsPaid($paidAt);

        $upcomingBooking = $this->booking(
            key: 'demo-upcoming-paid',
            unit: $firstUnit,
            checkIn: $today->copy()->addDay(),
            checkOut: $today->copy()->addDays(4),
            source: BookingSource::Web,
        );
        $this->payment($upcomingBooking, PaymentType::Payment, 'demo-payment-upcoming', $upcomingBooking->total, $today->copy()->setTime(9, 0));
        $upcomingBooking->refresh()->markAsPaid($today->copy()->setTime(9, 0));

        $confirmingBooking = $this->booking(
            key: 'demo-confirmed',
            unit: $secondUnit,
            checkIn: $today->copy()->subDays(10),
            checkOut: $today->copy()->subDays(8),
            source: BookingSource::Manual,
        );

        $cancelledBooking = $this->booking(
            key: 'demo-cancelled',
            unit: $secondUnit,
            checkIn: $today->copy()->subDays(7),
            checkOut: $today->copy()->subDays(5),
            source: BookingSource::Manual,
        );

        if ($cancelledBooking->status !== BookingStatus::Cancelled) {
            $cancelledBooking->cancel();
        }

        $expiredBooking = $this->booking(
            key: 'demo-expired',
            unit: $firstUnit,
            checkIn: $today->copy()->subDays(4),
            checkOut: $today->copy()->subDays(2),
            source: BookingSource::Manual,
            status: BookingStatus::Pending,
        );

        if (! $expiredBooking->isExpired()) {
            $expiredBooking->markAsExpired();
        }

        $this->booking(
            key: 'demo-pending',
            unit: $secondUnit,
            checkIn: $today->copy()->addDays(4),
            checkOut: $today->copy()->addDays(5),
            source: BookingSource::Web,
            status: BookingStatus::Pending,
        );

        $this->booking(
            key: 'demo-checkout-today',
            unit: $firstUnit,
            checkIn: $today->copy()->subDay(),
            checkOut: $today->copy(),
            source: BookingSource::Manual,
        );

        $blockedStart = $today->copy()->addDays(5)->toDateString();
        $blockedEnd = $today->copy()->addDays(6)->toDateString();
        $blockedDate = BlockedDate::query()
            ->where('unit_id', $secondUnit->id)
            ->where('note', 'demo')
            ->whereDate('start_date', $blockedStart)
            ->whereDate('end_date', $blockedEnd)
            ->first();

        if ($blockedDate === null) {
            BlockedDate::create([
                'unit_id' => $secondUnit->id,
                'start_date' => $blockedStart,
                'end_date' => $blockedEnd,
                'source' => 'manual',
                'note' => 'demo',
            ]);
        }
    }

    private function booking(
        string $key,
        Unit $unit,
        CarbonInterface $checkIn,
        CarbonInterface $checkOut,
        BookingSource $source,
        BookingStatus $status = BookingStatus::Confirmed,
    ): Booking {
        return $this->createBooking->handle([
            'unit' => $unit,
            'source' => $source,
            'status' => $status,
            'idempotency_key' => $key,
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'quantity' => 1,
            'guests' => min(2, $unit->max_guests),
            'guest_name' => 'Demo Guest',
            'guest_email' => 'demo@example.test',
            'guest_phone' => '08000000000',
            'locale' => 'id',
            'allow_past_check_in' => $checkIn->toDateString() < today(config('booking.timezone'))->toDateString(),
            'notes' => 'demo',
        ]);
    }

    private function payment(
        Booking $booking,
        PaymentType $type,
        string $reference,
        int $amount,
        CarbonInterface $paidAt,
    ): void {
        Payment::firstOrCreate([
            'provider' => PaymentProvider::Manual,
            'reference' => $reference,
            'type' => $type,
        ], [
            'booking_id' => $booking->id,
            'amount' => $amount,
            'status' => PaymentStatus::Succeeded,
            'method' => 'demo',
            'paid_at' => $paidAt,
            'payload' => ['demo' => true],
        ]);
    }
}
