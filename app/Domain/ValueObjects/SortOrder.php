<?php

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidValueException;

final readonly class SortOrder
{
    private const MAX_ORDER = 9999;

    private function __construct(
        public int $value,
    ) {}

    public static function fromInt(int $value): self
    {
        if ($value < 0 || $value > self::MAX_ORDER) {
            throw new InvalidValueException('Sort order must be between 0 and 9999.');
        }

        return new self($value);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
