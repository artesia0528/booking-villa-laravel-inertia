<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\RateDayType;
use Carbon\CarbonInterface;
use Database\Factories\RateRuleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $start_date
 * @property Carbon $end_date
 * @property RateDayType $day_type
 * @property int $price
 * @property int $priority
 */
#[Fillable(['unit_id', 'start_date', 'end_date', 'day_type', 'price', 'priority'])]
class RateRule extends Model
{
    /** @use HasFactory<RateRuleFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'day_type' => RateDayType::class,
            'price' => 'integer',
            'priority' => 'integer',
        ];
    }

    /** @return BelongsTo<Unit, $this> */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /** @param Builder<static> $query */
    public function scopeCoveringNight(Builder $query, CarbonInterface $night): void
    {
        $date = $night->toDateString();

        $query->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date);
    }
}
