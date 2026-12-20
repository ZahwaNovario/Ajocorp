<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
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
                TextInput::make('client_name')
                    ->maxLength(255),
                Select::make('status')
                    ->required()
                    ->default('completed')
                    ->options([
                        'completed' => 'Completed',
                        'in_progress' => 'In Progress',
                        'coming_soon' => 'Coming Soon',
                    ]),
                Textarea::make('summary')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('challenge')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('solution')
                    ->rows(3)
                    ->columnSpanFull(),
                TagsInput::make('tech_stack')
                    ->placeholder('Add stack item and press Enter')
                    ->columnSpanFull(),
                TextInput::make('live_url')
                    ->url()
                    ->rule('url:http,https')
                    ->maxLength(255),
                TextInput::make('repo_url')
                    ->url()
                    ->rule('url:http,https')
                    ->maxLength(255),
                FileUpload::make('thumbnail_path')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(2048)
                    ->directory('projects')
                    ->disk('public')
                    ->visibility('public')
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
