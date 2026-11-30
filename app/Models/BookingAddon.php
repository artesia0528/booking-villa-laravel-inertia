<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AddonPricingBasis;
use Database\Factories\BookingAddonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['booking_id', 'addon_id', 'name', 'pricing_basis', 'unit_price', 'quantity', 'total'])]
class BookingAddon extends Model
{
    /** @use HasFactory<BookingAddonFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'name' => 'array',
            'pricing_basis' => AddonPricingBasis::class,
            'unit_price' => 'integer',
            'quantity' => 'integer',
            'total' => 'integer',
        ];
    }

    /** @return BelongsTo<Booking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** @return BelongsTo<Addon, $this> */
    public function addon(): BelongsTo
    {
        return $this->belongsTo(Addon::class);
    }
}
