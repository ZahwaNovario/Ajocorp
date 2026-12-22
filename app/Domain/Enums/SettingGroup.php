<?php

namespace App\Domain\Enums;

enum SettingGroup: string
{
    case Identity = 'identity';
    case Hero = 'hero';
    case About = 'about';
    case Workflow = 'workflow';
    case Contact = 'contact';
    case General = 'general';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = ucfirst($case->value);
        }

        return $options;
    }
}
