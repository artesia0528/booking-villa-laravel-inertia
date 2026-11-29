<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UnitType;
use Database\Factories\UnitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'property_id',
    'parent_id',
    'type',
    'slug',
    'name',
    'summary',
    'description',
    'quantity',
    'bedrooms',
    'bathrooms',
    'max_guests',
    'base_guests',
    'min_stay',
    'max_stay',
    'base_price',
    'extra_guest_fee',
    'cleaning_fee',
    'check_in_time',
    'check_out_time',
    'allow_web_booking',
    'allow_whatsapp',
    'external_platform',
    'external_url',
    'ical_import_url',
    'ical_export_token',
    'is_active',
    'is_featured',
    'sort_order',
])]
#[Translatable('name', 'summary', 'description')]
class Unit extends Model implements HasMedia
{
    /** @use HasFactory<UnitFactory> */
    use HasFactory, HasTranslations, InteractsWithMedia, SoftDeletes;

    /** @var list<string> */
    public array $translatable = ['name', 'summary', 'description'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => UnitType::class,
            'quantity' => 'integer',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'max_guests' => 'integer',
            'base_guests' => 'integer',
            'min_stay' => 'integer',
            'max_stay' => 'integer',
            'base_price' => 'integer',
            'extra_guest_fee' => 'integer',
            'cleaning_fee' => 'integer',
            'allow_web_booking' => 'boolean',
            'allow_whatsapp' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function unitRooms(): HasMany
    {
        return $this->hasMany(UnitRoom::class);
    }

    public function rateRules(): HasMany
    {
        return $this->hasMany(RateRule::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function blockedDates(): HasMany
    {
        return $this->hasMany(BlockedDate::class);
    }

    public function unitCalendars(): HasMany
    {
        return $this->hasMany(UnitCalendar::class);
    }

    public function bookingNights(): HasMany
    {
        return $this->hasMany(BookingNight::class);
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'amenity_unit');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
    }
}
