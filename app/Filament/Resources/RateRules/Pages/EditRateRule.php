<?php

namespace App\Filament\Resources\RateRules\Pages;

use App\Filament\Resources\RateRules\RateRuleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRateRule extends EditRecord
{
    protected static string $resource = RateRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
