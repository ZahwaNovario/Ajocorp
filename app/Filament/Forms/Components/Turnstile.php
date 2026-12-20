<?php

namespace App\Filament\Forms\Components;

use App\Rules\Turnstile as TurnstileRule;
use App\Services\TurnstileVerifier;
use Filament\Forms\Components\Field;

class Turnstile extends Field
{
    protected string $view = 'filament.forms.components.turnstile';

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule(new TurnstileRule);
        $this->required(fn (): bool => app(TurnstileVerifier::class)->enabled());
        $this->dehydrated(false);
    }
}
