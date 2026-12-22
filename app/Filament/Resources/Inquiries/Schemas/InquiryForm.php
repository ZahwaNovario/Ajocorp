<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use App\Domain\Enums\InquiryStatus;
use App\Domain\StateMachines\InquiryStatusTransition;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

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
                    ->relationship('service', 'title')
                    ->searchable()
                    ->preload(),
                Textarea::make('project_brief')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),
                TextInput::make('budget_range'),
                Select::make('status')
                    ->required()
                    ->default(InquiryStatus::New->value)
                    ->options(InquiryStatus::options())
                    ->rule(function (?\App\Models\Inquiry $record) {
                        if ($record === null) {
                            return null;
                        }

                        $transitions = app(InquiryStatusTransition::class);

                        return Rule::in(array_values(array_map(
                            static fn (InquiryStatus $case): string => $case->value,
                            array_filter(
                                InquiryStatus::cases(),
                                static fn (InquiryStatus $target): bool => $transitions->canTransition($record->statusEnum(), $target)
                            )
                        )));
                    }),
            ]);
    }
}
