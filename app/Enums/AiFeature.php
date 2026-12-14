<?php

namespace App\Enums;

/**
 * Feature that called the model (AiCall.feature).
 */
enum AiFeature: string
{
    case Training = 'training';
    case Opener = 'opener';
    case Diagnostic = 'diagnostic';

    public function label(): string
    {
        return match ($this) {
            self::Training => 'Rizz du jour',
            self::Opener => 'Opener',
            self::Diagnostic => 'Test administrateur',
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
