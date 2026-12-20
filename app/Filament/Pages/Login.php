<?php

namespace App\Filament\Pages;

use App\Filament\Forms\Components\Turnstile;
use App\Services\TurnstileVerifier;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Schema;

class Login extends BaseLogin
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
                Turnstile::make('turnstile_token')
                    ->label('Security check')
                    ->visible(fn (): bool => app(TurnstileVerifier::class)->enabled()),
            ]);
    }
}
