<?php

namespace App\Domain\Enums;

enum InquiryStatus: string
{
    case New = 'new';
    case Reviewed = 'reviewed';
    case Contacted = 'contacted';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'New',
            self::Reviewed => 'Reviewed',
            self::Contacted => 'Contacted',
            self::Closed => 'Closed',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::New->value => self::New->label(),
            self::Reviewed->value => self::Reviewed->label(),
            self::Contacted->value => self::Contacted->label(),
            self::Closed->value => self::Closed->label(),
        ];
    }
}
