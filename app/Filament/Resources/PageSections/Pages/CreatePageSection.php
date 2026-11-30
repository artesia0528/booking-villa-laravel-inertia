<?php

namespace App\Filament\Resources\PageSections\Pages;

use App\Filament\Resources\PageSections\PageSectionResource;
use App\Filament\Resources\PageSections\Schemas\PageSectionForm;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreatePageSection extends CreateRecord
{
    protected static string $resource = PageSectionResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return PageSectionForm::normalize($data);
    }

    protected function afterCreate(): void
    {
        Notification::make()->success()->title(__('admin.notification.section_saved'))->send();
    }
}
