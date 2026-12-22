<?php

namespace App\Domain\Enums;

enum ProjectStatus: string
{
    case Draft = 'draft';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case ComingSoon = 'coming_soon';

    public function isPubliclyVisible(): bool
    {
        return match ($this) {
            self::Completed, self::InProgress, self::ComingSoon => true,
            self::Draft => false,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
            self::ComingSoon => 'Coming Soon',
        };
    }

    /**
     * @return list<string>
     */
    public static function publicValues(): array
    {
        return [
            self::Completed->value,
            self::InProgress->value,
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
            self::InProgress->value => self::InProgress->label(),
            self::Completed->value => self::Completed->label(),
            self::ComingSoon->value => self::ComingSoon->label(),
        ];
    }
}
