<?php

namespace App\Enums;

/**
 * Dating app where the match was found.
 */
enum Platform: string
{
    case Tinder = 'tinder';
    case Bumble = 'bumble';
    case Hinge = 'hinge';
    case Happn = 'happn';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Tinder => 'Tinder',
            self::Bumble => 'Bumble',
            self::Hinge => 'Hinge',
            self::Happn => 'happn',
            self::Other => 'Autre',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
