<?php

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidValueException;

final readonly class WhatsAppNumber
{
    private function __construct(
        public string $digits,
    ) {}

    public static function tryFrom(?string $raw, string $defaultCountryCode = '62'): ?self
    {
        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = $defaultCountryCode.substr($digits, 1);
        }

        if (strlen($digits) < 8 || strlen($digits) > 15) {
            throw new InvalidValueException('WhatsApp number must contain between 8 and 15 digits.');
        }

        return new self($digits);
    }

    public function toChatUrl(): string
    {
        return 'https://wa.me/'.$this->digits;
    }

    public function __toString(): string
    {
        return $this->digits;
    }
}
