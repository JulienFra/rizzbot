<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Lowercase words without accents, punctuation nor invisible characters: what the
 * text filters compare.
 */
class PlainWords
{
    public static function from(string $text): string
    {
        $visible = (string) preg_replace('/[\p{Cf}\p{Mn}]+/u', '', $text);

        return trim((string) preg_replace('/[^a-z0-9]+/', ' ', Str::lower(Str::ascii($visible))));
    }
}
