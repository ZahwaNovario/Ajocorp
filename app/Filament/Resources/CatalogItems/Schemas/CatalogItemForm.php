<?php

namespace App\Filament\Resources\CatalogItems\Schemas;

use App\Domain\Enums\CatalogStatus;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CatalogItemForm
{
    public static function configure(Schema $schema): Schema
    {
        $previewOptions = collect(config('catalog.previews', []))
            ->mapWithKeys(static fn (array $preview, string $key): array => [$key => $preview['label'] ?? $key])
            ->all();

        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set, string $operation): void {
                        if ($operation === 'create' && filled($state)) {
                            $set('slug', Str::slug($state));
                        }
                    }),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Select::make('catalog_category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('service_id')
                    ->label('Related service')
                    ->relationship('service', 'title')
                    ->searchable()
                    ->preload(),
                Select::make('status')
                    ->required()
                    ->default(CatalogStatus::Draft->value)
                    ->options(CatalogStatus::options()),
                Textarea::make('summary')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->rows(6)
                    ->columnSpanFull(),
                TagsInput::make('features')
                    ->placeholder('Add feature and press Enter')
                    ->columnSpanFull(),
                TagsInput::make('tech_stack')
                    ->placeholder('Add stack item and press Enter')
                    ->columnSpanFull(),
                TextInput::make('starting_price')
                    ->label('Starting price (IDR)')
                    ->numeric()
                    ->minValue(0)
                    ->helperText('Leave empty if the price should not be shown.'),
                TextInput::make('demo_url')
                    ->label('Demo URL')
                    ->url()
                    ->rule('url:http,https')
                    ->maxLength(255),
                Select::make('preview_key')
                    ->label('Preview template')
                    ->options($previewOptions)
                    ->nullable()
                    ->rule(Rule::in(array_keys($previewOptions)))
                    ->helperText('Registered Blade previews in config/catalog.php.'),
                FileUpload::make('thumbnail_path')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(2048)
                    ->directory('catalog')
                    ->disk('public')
                    ->visibility('public')
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    ->required()
                    ->default(false),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(9999)
                    ->default(0),
            ]);
    }
}
