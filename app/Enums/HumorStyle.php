<?php

namespace App\Enums;

/**
 * Humor style of the user.
 */
enum HumorStyle: string
{
    case Dry = 'dry';
    case Absurd = 'absurd';
    case Teasing = 'teasing';
    case Kind = 'kind';

    public function label(): string
    {
        return match ($this) {
            self::Dry => 'Pince-sans-rire',
            self::Absurd => 'Absurde',
            self::Teasing => 'Taquin',
            self::Kind => 'Bienveillant',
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
