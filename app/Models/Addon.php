<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AddonPricingBasis;
use Database\Factories\AddonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

/**
 * @property AddonPricingBasis $pricing_basis
 * @property int $price
 * @property bool $is_active
 */
#[Fillable(['name', 'description', 'price', 'pricing_basis', 'is_active'])]
#[Translatable('name', 'description')]
class Addon extends Model
{
    /** @use HasFactory<AddonFactory> */
    use HasFactory, HasTranslations;

    /** @var list<string> */
    public array $translatable = ['name', 'description'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pricing_basis' => AddonPricingBasis::class,
            'price' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
