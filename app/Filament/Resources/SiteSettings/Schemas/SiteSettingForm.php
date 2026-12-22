<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use App\Domain\Enums\SettingGroup;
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
                    ->default(SettingGroup::General->value)
                    ->options(SettingGroup::options()),
                Textarea::make('value')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }
}
