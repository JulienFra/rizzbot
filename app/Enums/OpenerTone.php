<?php

namespace App\Enums;

/**
 * Tone of a generated opener.
 */
enum OpenerTone: string
{
    case Funny = 'funny';
    case Curious = 'curious';
    case Direct = 'direct';
    case Kind = 'kind';

    public function label(): string
    {
        return match ($this) {
            self::Funny => 'Drôle',
            self::Curious => 'Curieux',
            self::Direct => 'Direct',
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
