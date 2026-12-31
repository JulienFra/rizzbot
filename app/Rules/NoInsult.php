<?php

namespace App\Rules;

use App\Support\PlainWords;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Rejects blatant insults, slurs and crude demands before any call is paid. The model
 * judges the rest (irony, remarks on the body, threats). Not used on a match's bio,
 * which the user only copies: « pas de connards » is a common one.
 */
class NoInsult implements ValidationRule
{
    private const INSULTS = '/\b(conn?ard(e?s?)|conn?asses?|salopes?|salauds?|putes?|encules?|fdp|ntm|batarde?s?|pouff?iasses?|grognasses?|petasses?'
        .'|pd|pedes?|tapettes?|tarlouzes?|gouines?|negres?|negresses?|bougnoule?s?|bicots?|youpins?|chinetoques?|mongole?s?|triso'
        .'|ta gueule|nique (ta|tes|toi|vos)|va (te|vous) faire|(sale|grosse?) (chienne|vache|truie|merde|conne?)|suce (moi|ma|mon)|ma bite|mes couilles)\b/';

    /** Digits and signs used in place of letters. */
    private const LOOKALIKES = ['0' => 'o', '1' => 'i', '3' => 'e', '4' => 'a', '5' => 's', '@' => 'a', '$' => 's'];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && self::matches($value)) {
            $fail('Reste respectueux : retire les insultes et les propos déplacés.');
        }
    }

    public static function matches(string $text): bool
    {
        return preg_match(self::INSULTS, PlainWords::from($text)) === 1
            || preg_match(self::INSULTS, PlainWords::from(strtr($text, self::LOOKALIKES))) === 1;
    }
}
