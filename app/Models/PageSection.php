<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PageSectionType;
use Database\Factories\PageSectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Fillable(['page', 'key', 'type', 'content', 'settings', 'sort_order', 'is_active'])]
#[Translatable('content')]
class PageSection extends Model implements HasMedia
{
    /** @use HasFactory<PageSectionFactory> */
    use HasFactory, HasTranslations, InteractsWithMedia;

    /** @var list<string> */
    public array $translatable = ['content'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => PageSectionType::class,
            'content' => 'array',
            'settings' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    #[Scope]
    protected function forPage(Builder $query, string $page): void
    {
        $query->where('page', $page);
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('background')->singleFile();
        $this->addMediaCollection('images');
    }
}
