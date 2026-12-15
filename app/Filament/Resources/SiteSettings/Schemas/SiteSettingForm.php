<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Select::make('group')
                    ->required()
                    ->default('general')
                    ->options([
                        'identity' => 'Identity',
                        'hero' => 'Hero',
                        'about' => 'About',
                        'workflow' => 'Workflow',
                        'contact' => 'Contact',
                        'general' => 'General',
                    ]),
                Textarea::make('value')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }
}
