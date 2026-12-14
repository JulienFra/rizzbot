<?php

namespace App\Services\Ai;

use RuntimeException;

/**
 * The user reached the daily quota of their tier, or already has a call running.
 */
class QuotaExceededException extends RuntimeException
{
    public static function daily(): self
    {
        return new self('Tu as atteint ta limite du jour. Reviens demain ou passe Premium.');
    }

    public static function busy(): self
    {
        return new self('Une demande est déjà en cours. Attends la réponse du coach.');
    }
}
