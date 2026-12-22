<?php

namespace App\Rules;

use App\Domain\Contracts\TurnstileGateway;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class Turnstile implements ValidationRule
{
    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $verifier = app(TurnstileGateway::class);

        if (! $verifier->enabled() || blank($value)) {
            return;
        }

        if (! is_string($value) || ! $verifier->verify($value, request()->ip())) {
            $fail('Verification failed. Please complete the security check and try again.');
        }
    }
}
