<?php

namespace App\Filament\Resources\PageSections\Pages;

use App\Filament\Resources\PageSections\PageSectionResource;
use App\Filament\Resources\PageSections\Schemas\PageSectionForm;
use App\Models\PageSection;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditPageSection extends EditRecord
{
    protected static string $resource = PageSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_site')
                ->label(__('admin.actions.view_site'))
                ->url(fn (PageSection $record): string => route('home', ['locale' => config('app.locale')]).'#'.$record->key)
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        return PageSectionForm::normalize($data);
    }

    protected function afterSave(): void
    {
        Notification::make()->success()->title(__('admin.notification.section_saved'))->send();
    }
}
