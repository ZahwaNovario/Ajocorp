<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class InquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('contact_info'),
                Select::make('service_id')
                    ->relationship('service', 'title'),
                Textarea::make('project_brief')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('budget_range'),
                TextInput::make('status')
                    ->required()
                    ->default('new'),
            ]);
    }
}
