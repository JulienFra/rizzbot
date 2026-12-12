<?php

namespace App\Enums;

/**
 * Typed AI failure (O5).
 */
enum AiErrorType: string
{
    case Timeout = 'timeout';
    case ProviderDown = 'provider_down';
    case CreditExhausted = 'credit_exhausted';
    case InvalidResponse = 'invalid_response';

    public function label(): string
    {
        return match ($this) {
            self::Timeout => 'Délai dépassé',
            self::ProviderDown => 'Fournisseur en panne',
            self::CreditExhausted => 'Crédit épuisé',
            self::InvalidResponse => 'Réponse inexploitable',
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
