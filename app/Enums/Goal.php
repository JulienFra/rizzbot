<?php

namespace App\Enums;

/**
 * What the user is looking for.
 */
enum Goal: string
{
    case Serious = 'serious';
    case Casual = 'casual';
    case Friendship = 'friendship';
    case Unsure = 'unsure';

    public function label(): string
    {
        return match ($this) {
            self::Serious => 'Une relation sérieuse',
            self::Casual => 'Du casual',
            self::Friendship => 'De l\'amitié',
            self::Unsure => 'Je ne sais pas encore',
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
