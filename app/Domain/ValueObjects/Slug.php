<?php

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidValueException;

final readonly class Slug
{
    private const PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    private function __construct(
        public string $value,
    ) {}

    public static function fromString(string $raw): self
    {
        $normalized = strtolower(trim($raw));

        if ($normalized === '' || strlen($normalized) > 255 || preg_match(self::PATTERN, $normalized) !== 1) {
            throw new InvalidValueException('Slug must contain only lowercase letters, digits, and single hyphens.');
        }

        return new self($normalized);
    }

    public static function isValid(string $raw): bool
    {
        $normalized = strtolower(trim($raw));

        return $normalized !== ''
            && strlen($normalized) <= 255
            && preg_match(self::PATTERN, $normalized) === 1;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
