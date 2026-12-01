<?php

namespace App\Filament\Resources\PageSections\Schemas;

use App\Enums\PageSectionType;
use App\Models\PageSection;
use App\Support\MediaAltFields;
use App\Support\SectionRegistry;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PageSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        $heroVisible = fn (Get $get): bool => $get('type') === PageSectionType::Hero->value;
        $imagesVisible = fn (Get $get): bool => in_array($get('type'), [
            PageSectionType::ImageText->value,
            PageSectionType::Gallery->value,
        ], true);

        $backgroundAlt = array_map(
            fn ($field) => $field->visible($heroVisible),
            MediaAltFields::make('background', __('admin.fields.background')),
        );
        $imagesAlt = array_map(
            fn ($field) => $field->visible($imagesVisible),
            MediaAltFields::make('images', __('admin.fields.images')),
        );

        $components = [
            Select::make('page')
                ->label(__('admin.fields.page'))
                ->options(SectionRegistry::pageOptions())
                ->searchable()
                ->default(fn (): ?string => is_string(request()->query('page')) ? (string) request()->query('page') : null)
                ->required(),
            TextInput::make('key')
                ->label(__('admin.fields.key'))
                ->required(),
            Select::make('type')
                ->label(__('admin.fields.type'))
                ->options(PageSectionType::class)
                ->live()
                ->default(PageSectionType::Text->value)
                ->required(),
            TextInput::make('sort_order')
                ->label(__('admin.fields.sort_order'))
                ->numeric()
                ->default(0)
                ->required(),
            Toggle::make('is_active')
                ->label(__('admin.fields.is_active'))
                ->default(true),
            MediaAltFields::upload('background', __('admin.fields.background'))->visible($heroVisible),
            ...$backgroundAlt,
            MediaAltFields::upload('images', __('admin.fields.images'), true)->visible($imagesVisible),
            ...$imagesAlt,
        ];

        foreach (PageSectionType::cases() as $type) {
            $fields = [];

            foreach (config('locales') as $locale => $localeName) {
                foreach (SectionRegistry::contentFields($type) as $definition) {
                    $key = $definition['key'];
                    $field = $definition['control'] === 'textarea'
                        ? ($key === 'body' && $type === PageSectionType::Text
                            ? MarkdownEditor::make("content.{$locale}.{$key}")
                                ->helperText(__('admin.helpers.markdown_heading'))
                            : Textarea::make("content.{$locale}.{$key}"))
                        : TextInput::make("content.{$locale}.{$key}");

                    $fields[] = $field
                        ->label($definition['label']." · {$localeName}")
                        ->formatStateUsing(fn (?PageSection $record): mixed => $record?->getTranslations('content')[$locale][$key] ?? null)
                        ->columnSpanFull();
                }
            }

            foreach (SectionRegistry::settingsFields($type) as $definition) {
                $key = $definition['key'];
                $formatState = fn (?PageSection $record): mixed => is_array($settings = $record?->getAttribute('settings')) ? ($settings[$key] ?? null) : null;

                if ($definition['control'] === 'select') {
                    $fields[] = Select::make("settings.{$key}")
                        ->label($definition['label'])
                        ->options($definition['options'] ?? [])
                        ->formatStateUsing($formatState);

                    continue;
                }

                $field = TextInput::make("settings.{$key}")
                    ->label($definition['label'])
                    ->formatStateUsing($formatState);

                $fields[] = $definition['control'] === 'numeric' ? $field->numeric() : $field;
            }

            if ($fields !== []) {
                $components[] = Section::make(__('admin.resources.page_sections')." · {$type->value}")
                    ->visible(fn (Get $get): bool => $get('type') === $type->value)
                    ->schema($fields);
            }
        }

        return $schema->components($components);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalize(array $data): array
    {
        $type = SectionRegistry::typeFrom($data['type'] ?? null);
        $content = SectionRegistry::emptyContent($type);

        foreach ((array) ($data['content'] ?? []) as $locale => $fields) {
            if (! is_array($fields)) {
                continue;
            }

            foreach ($fields as $key => $value) {
                if (array_key_exists($key, $content[(string) $locale] ?? [])) {
                    $content[(string) $locale][$key] = (string) $value;
                }
            }
        }

        $settings = SectionRegistry::emptySettings($type);
        foreach ((array) ($data['settings'] ?? []) as $key => $value) {
            if (array_key_exists($key, $settings)) {
                $settings[$key] = is_numeric($value) ? (float) $value : (string) $value;
            }
        }

        $data['type'] = $type->value;
        $data['content'] = $content;
        $data['settings'] = $settings;

        return $data;
    }
}
