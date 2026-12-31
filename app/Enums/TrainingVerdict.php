<?php

namespace App\Enums;

/**
 * What the coach decides before scoring an answer. Only Scored is stored.
 */
enum TrainingVerdict: string
{
    case Scored = 'ok';
    case OffTopic = 'hors_sujet';
    case Disrespectful = 'irrespectueux';

    /** Shown to the user when nothing is scored. */
    public function refusal(): string
    {
        return match ($this) {
            self::Scored => '',
            self::OffTopic => 'Ici, on ne fait que du Rizz : écris le message que tu enverrais à cette personne. Rien n’a été noté ni enregistré, mais cet essai compte dans ta limite du jour.',
            self::Disrespectful => 'Le coach ne note pas ce message : il est insultant ou déplacé. Reste respectueux et reformule. Rien n’a été enregistré, mais cet essai compte dans ta limite du jour.',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
