<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use Carbon\CarbonImmutable;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property PaymentType $type
 * @property PaymentProvider $provider
 * @property PaymentStatus $status
 * @property int $amount
 * @property Carbon|null $paid_at
 * @property array<string, mixed> $payload
 */
#[Fillable(['booking_id', 'type', 'provider', 'reference', 'amount', 'status', 'method', 'paid_at', 'payload'])]
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => PaymentType::class,
            'provider' => PaymentProvider::class,
            'status' => PaymentStatus::class,
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'payload' => 'array',
        ];
    }

    /** @return BelongsTo<Booking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** @return Attribute<?CarbonImmutable, mixed> */
    protected function paidAt(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value): mixed => $value === null ? null : CarbonImmutable::parse($value)->utc()->startOfSecond(),
            set: fn (mixed $value): mixed => $value === null ? null : CarbonImmutable::parse($value)->utc()->startOfSecond(),
        )->withoutObjectCaching();
    }
}
