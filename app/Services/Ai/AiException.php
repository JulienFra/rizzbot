<?php

namespace App\Services\Ai;

use App\Enums\AiErrorType;
use RuntimeException;

/**
 * Typed AI failure (O5). The message is safe to show to the user.
 */
class AiException extends RuntimeException
{
    public function __construct(
        public readonly AiErrorType $type,
        public readonly ?AiResponse $response = null,
    ) {
        parent::__construct(self::userMessage($type));
    }

    public static function userMessage(AiErrorType $type): string
    {
        return match ($type) {
            AiErrorType::Timeout => 'Le coach met trop de temps à répondre. Ta réponse est conservée, réessaie dans un instant.',
            AiErrorType::ProviderDown => 'Le service IA est momentanément indisponible.',
            AiErrorType::CreditExhausted => 'Le service IA est en pause pour aujourd’hui.',
            AiErrorType::InvalidResponse => 'Le coach a répondu quelque chose d’incompréhensible. Réessaie.',
        };
    }

    public function status(): int
    {
        return match ($this->type) {
            AiErrorType::Timeout => 504,
            AiErrorType::InvalidResponse => 502,
            default => 503,
        };
    }
}
