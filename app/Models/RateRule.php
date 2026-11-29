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

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function scopeCoveringNight(Builder $query, CarbonInterface $night): void
    {
        $date = $night->toDateString();

        $query->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date);
    }
}
