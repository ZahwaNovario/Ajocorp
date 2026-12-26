<?php

namespace App\Domain\Enums;

enum CatalogStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case ComingSoon = 'coming_soon';

    public function isPubliclyVisible(): bool
    {
        return match ($this) {
            self::Published, self::ComingSoon => true,
            self::Draft => false,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Published => 'Published',
            self::ComingSoon => 'Coming Soon',
        };
    }

    /**
     * @return list<string>
     */
    public static function publicValues(): array
    {
        return [
            self::Published->value,
            self::ComingSoon->value,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::Draft->value => self::Draft->label(),
            self::Published->value => self::Published->label(),
            self::ComingSoon->value => self::ComingSoon->label(),
        ];
    }
}
