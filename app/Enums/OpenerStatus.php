<?php

namespace App\Enums;

/**
 * Lifecycle of an opener.
 */
enum OpenerStatus: string
{
    case Proposed = 'proposed';
    case Sent = 'sent';
    case Replied = 'replied';
    case NoReply = 'no_reply';

    public function label(): string
    {
        return match ($this) {
            self::Proposed => 'Proposé',
            self::Sent => 'Envoyé',
            self::Replied => 'Réponse reçue',
            self::NoReply => 'Sans réponse',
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
