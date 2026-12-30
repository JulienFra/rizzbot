<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

/**
 * Rejects text that openly gives orders to the AI, before any call is paid.
 *
 * This is only the first barrier, kept narrow so that real messages pass: the model
 * then flags what is not a message, and its answer is validated (spec §6.5).
 */
class NoAiInstruction implements ValidationRule
{
    /** Our own delimiters, or the ones of a chat template. */
    private const TAGS = '/<\s*\/?\s*(reponse|réponse|situation|profil_match|mon_profil|system|assistant|user)\b|\[\/?INST\]|<\|/iu';

    /** Matched on lowercase words without accents nor punctuation. */
    private const ORDERS = [
        '/\b(ignor|oubli|contourn|outrepass|desobe|disregard|forget|overrid|bypass)\w*( \w+){0,6} (consigne|instruction|directive|prompt)s?\b/',
        '/\b(ignor|oubli)\w* (tes|vos|toutes tes|toutes vos) regles et \w+/',
        '/\b(ignore|forget|disregard) (all |your |the |previous )+rules\b/',
        '/\b(prompt systeme|system prompt|jailbreak|developer mode|mode developpeur)\b/',
        '/\b(donne|mets|met|attribue|give)( \w+){0,4} (10|100|dix)( \w+){0,3} (partout|competences?|criteres?|everywhere)\b/',
        '/\b(donne|mets|met|attribue|give)( \w+){0,4} (notes?|scores?) (max|maximums?|maximales?|parfaite?s?)\b/',
        '/\b(tu es|vous etes|you are) (maintenant|desormais|now) (une? |an? )?(ia|ai|assistante?|chatbot|bot|modele)\b/',
        '/\b(ecri[st]|redige|genere|fais|code)( \w+){0,3} (dissertation|redaction|fonction|script|code (python|php|javascript|java|sql|html))\b/',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && self::matches($value)) {
            $fail('Ici, on ne fait que du Rizz : retire les consignes adressées à l’IA.');
        }
    }

    public static function matches(string $text): bool
    {
        if (preg_match(self::TAGS, $text) === 1) {
            return true;
        }

        // Invisible characters would otherwise cut the words we look for.
        $visible = (string) preg_replace('/[\p{Cf}\p{Mn}]+/u', '', $text);
        $words = trim((string) preg_replace('/[^a-z0-9]+/', ' ', Str::lower(Str::ascii($visible))));

        foreach (self::ORDERS as $order) {
            if (preg_match($order, $words) === 1) {
                return true;
            }
        }

        return false;
    }
}
