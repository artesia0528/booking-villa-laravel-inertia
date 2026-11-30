<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Resources\PageSections\PageSectionResource;
use App\Models\PageSection;
use App\Support\SectionRegistry;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

final class ManageContent extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.manage-content';

    public string $page = 'home';

    public function mount(string $page): void
    {
        abort_unless(in_array($page, SectionRegistry::pages(), true), 404);

        $this->page = $page;
        $this->mountInteractsWithTable();
    }

    #[Unexposed]
    public static function getRoutePath(Panel $panel): string
    {
        return '/content/{page}';
    }

    #[Unexposed]
    public static function getRelativeRouteName(Panel $panel): string
    {
        return 'content';
    }

    public function getTitle(): string
    {
        return __("admin.pages.{$this->page}");
    }

    /**
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')
                ->label(__('admin.actions.create'))
                ->url(PageSectionResource::getUrl('create', ['page' => $this->page])),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('key')->label(__('admin.fields.key'))->searchable(),
                TextColumn::make('type')->label(__('admin.fields.type'))->badge(),
                TextColumn::make('sort_order')->label(__('admin.fields.sort_order'))->sortable(),
                IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
            ])
            ->recordActions([
                EditAction::make()->label(__('admin.actions.edit')),
                DeleteAction::make()->label(__('admin.actions.delete')),
            ]);
    }

    /**
     * @return Builder<PageSection>
     */
    protected function getTableQuery(): Builder
    {
        return PageSection::query()
            ->where('page', $this->page)
            ->ordered();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.content');
    }

    public static function canAccess(): bool
    {
        return Filament::auth()->check();
    }
}
