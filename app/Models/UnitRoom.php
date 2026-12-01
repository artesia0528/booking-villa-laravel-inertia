<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\MediaConversions;
use Database\Factories\UnitRoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Fillable(['unit_id', 'name', 'bed_type', 'sort_order'])]
#[Translatable('name')]
class UnitRoom extends Model implements HasMedia
{
    /** @use HasFactory<UnitRoomFactory> */
    use HasFactory, HasTranslations, InteractsWithMedia;

    /** @var list<string> */
    public array $translatable = ['name'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<Unit, $this> */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery');
        MediaConversions::register($this, ['gallery']);
    }
}
