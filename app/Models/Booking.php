<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property BookingSource $source
 * @property BookingStatus $status
 * @property Carbon $check_in
 * @property Carbon $check_out
 * @property Carbon|null $expires_at
 * @property Carbon|null $paid_at
 * @property Carbon|null $cancelled_at
 */
#[Fillable([
    'code',
    'unit_id',
    'user_id',
    'guest_name',
    'guest_email',
    'guest_phone',
    'locale',
    'check_in',
    'check_out',
    'nights',
    'guests',
    'quantity',
    'source',
    'status',
    'subtotal',
    'extra_guest_total',
    'cleaning_fee',
    'addons_total',
    'discount',
    'total',
    'expires_at',
    'paid_at',
    'cancelled_at',
    'idempotency_key',
    'notes',
])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source' => BookingSource::class,
            'status' => BookingStatus::class,
            'locale' => 'string',
            'check_in' => 'date',
            'check_out' => 'date',
            'nights' => 'integer',
            'guests' => 'integer',
            'quantity' => 'integer',
            'subtotal' => 'integer',
            'extra_guest_total' => 'integer',
            'cleaning_fee' => 'integer',
            'addons_total' => 'integer',
            'discount' => 'integer',
            'total' => 'integer',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    /** @return Attribute<?CarbonImmutable, mixed> */
    protected function paidAt(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value): mixed => $value === null ? null : CarbonImmutable::parse($value)->utc()->startOfSecond(),
            set: fn (mixed $value): mixed => $value === null ? null : CarbonImmutable::parse($value)->utc()->startOfSecond(),
        )->withoutObjectCaching();
    }

    /** @return BelongsTo<Unit, $this> */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<BookingAddon, $this> */
    public function bookingAddons(): HasMany
    {
        return $this->hasMany(BookingAddon::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** @return HasMany<BookingNight, $this> */
    public function bookingNights(): HasMany
    {
        return $this->hasMany(BookingNight::class);
    }

    public function markAsExpired(): void
    {
        $this->forceFill(['status' => BookingStatus::Expired])->save();
    }

    public function markAsPaid(CarbonInterface $paidAt): void
    {
        if ($this->status === BookingStatus::Paid && $this->paid_at !== null) {
            return;
        }

        $this->forceFill([
            'status' => BookingStatus::Paid,
            'paid_at' => $paidAt,
            'expires_at' => null,
        ])->save();
    }

    public function cancel(): void
    {
        $this->forceFill([
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => now(),
        ])->save();
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, [
            BookingStatus::Pending,
            BookingStatus::Confirmed,
            BookingStatus::Paid,
        ], true);
    }

    public function isExpired(): bool
    {
        return $this->status === BookingStatus::Expired;
    }
}
