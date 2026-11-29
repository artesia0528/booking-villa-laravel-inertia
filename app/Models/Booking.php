<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bookingAddons(): HasMany
    {
        return $this->hasMany(BookingAddon::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function bookingNights(): HasMany
    {
        return $this->hasMany(BookingNight::class);
    }
}
