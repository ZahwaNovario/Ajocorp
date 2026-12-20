<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('role')
                    ->required(),
                Textarea::make('bio')
                    ->columnSpanFull(),
                TextInput::make('avatar_path'),
                TextInput::make('github_url')
                    ->url()
                    ->rule('url:http,https')
                    ->maxLength(255),
                TextInput::make('linkedin_url')
                    ->url()
                    ->rule('url:http,https')
                    ->maxLength(255),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
