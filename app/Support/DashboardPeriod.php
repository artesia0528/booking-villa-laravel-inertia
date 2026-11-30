<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Throwable;

final class DashboardPeriod
{
    public function __construct(
        public readonly CarbonImmutable $start,
        public readonly CarbonImmutable $end,
    ) {}

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            'today' => __('admin.dashboard.today'),
            '7d' => __('admin.dashboard.last_7_days'),
            '30d' => __('admin.dashboard.last_30_days'),
            'month' => __('admin.dashboard.this_month'),
            'year' => __('admin.dashboard.this_year'),
            'custom' => __('admin.dashboard.custom'),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public static function fromFilters(array $filters): self
    {
        $preset = (string) ($filters['preset'] ?? '30d');
        $today = CarbonImmutable::today(config('booking.timezone'));

        if ($preset === 'custom') {
            try {
                $start = CarbonImmutable::parse((string) ($filters['startDate'] ?? $today->subDays(29)->toDateString()), config('booking.timezone'))->startOfDay();
                $end = CarbonImmutable::parse((string) ($filters['endDate'] ?? $today->toDateString()), config('booking.timezone'))->endOfDay();
            } catch (Throwable) {
                return self::lastDays(30);
            }

            if ($start->gt($end) || $start->diffInDays($end) > 366) {
                return self::lastDays(30);
            }

            return new self($start, $end);
        }

        return match ($preset) {
            'today' => new self($today->startOfDay(), $today->endOfDay()),
            '7d' => self::lastDays(7),
            'month' => new self($today->startOfMonth(), $today->endOfMonth()),
            'year' => new self($today->startOfYear(), $today->endOfYear()),
            default => self::lastDays(30),
        };
    }

    public static function lastDays(int $days): self
    {
        $today = CarbonImmutable::today(config('booking.timezone'));

        return new self($today->subDays($days - 1)->startOfDay(), $today->endOfDay());
    }

    public function startUtc(): CarbonImmutable
    {
        return $this->start->utc();
    }

    public function endUtc(): CarbonImmutable
    {
        return $this->end->utc();
    }

    public function timezoneLabel(): string
    {
        return __('admin.dashboard.timezone_wib');
    }

    public function nights(): int
    {
        return (int) $this->start->copy()->startOfDay()->diffInDays($this->end->copy()->startOfDay()) + 1;
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function apply(Builder $query, string $column): Builder
    {
        return $query->whereBetween($column, [$this->startUtc(), $this->endUtc()]);
    }
}
