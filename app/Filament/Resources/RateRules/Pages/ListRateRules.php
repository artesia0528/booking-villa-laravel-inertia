<?php

namespace App\Filament\Resources\RateRules\Pages;

use App\Filament\Resources\RateRules\RateRuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRateRules extends ListRecords
{
    protected static string $resource = RateRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
