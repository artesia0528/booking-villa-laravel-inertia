<?php

declare(strict_types=1);

namespace App\Http\Resources\Public;

use App\Enums\SettingKey;
use App\Models\Setting;
use App\Support\PublicTranslation;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class PublicSettingsResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Collection<string, Setting> $settings */
        $settings = $this->resource;
        $locale = (string) app()->getLocale();
        $payload = [];

        foreach (SettingKey::publicKeys() as $key) {
            $value = $settings->has($key->value)
                ? $settings->get($key->value)->value
                : $key->defaultValue();

            $payload[$key->value] = is_array($value)
                ? PublicTranslation::value($value, $locale)
                : (string) $value;
        }

        return $payload;
    }
}
