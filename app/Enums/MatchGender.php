<?php

namespace App\Enums;

/**
 * Who the user talks to in a scenario. Any = gender-neutral scenario.
 */
enum MatchGender: string
{
    case Woman = 'woman';
    case Man = 'man';
    case Any = 'any';

    public function label(): string
    {
        return match ($this) {
            self::Woman => 'Une femme',
            self::Man => 'Un homme',
            self::Any => 'Neutre',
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
