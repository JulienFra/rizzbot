<?php

namespace App\Services\Ai;

use App\Enums\AiFeature;

/**
 * Deterministic answers for tests and local development: no network, no cost.
 */
class FakeAiProvider implements AiProvider
{
    public const MODEL = 'fake/rizzbot-coach';

    public function complete(AiRequest $request): AiResponse
    {
        $data = match (match ($request->schemaName) {
            'openers' => AiFeature::Opener,
            'training' => AiFeature::Training,
            default => $request->feature,
        }) {
            AiFeature::Training => [
                'verdict' => 'ok',
                'scores' => ['humour' => 7, 'originalite' => 6, 'personnalisation' => 5, 'confiance' => 8, 'respect' => 9],
                'strengths' => ['Tu rebondis sur un détail du profil.'],
                'improvements' => ['Termine par une question ouverte.'],
                'improved_example' => 'Alors, team randonnée du dimanche ou team grasse matinée ?',
            ],
            AiFeature::Opener => [
                'refused' => false,
                'refusal_reason' => null,
                'openers' => [
                    ['message' => 'Ta photo de rando pose une question : sommet ou pique-nique ?', 'tone' => 'funny', 'angle' => 'Randonnée'],
                    ['message' => 'Quel est le dernier endroit qui t’a vraiment surpris ?', 'tone' => 'curious', 'angle' => 'Voyages'],
                    ['message' => 'On a le brunch en commun. Ton adresse préférée ?', 'tone' => 'direct', 'angle' => 'Brunch'],
                ],
            ],
            AiFeature::Diagnostic => ['reply' => 'Le coach est prêt.'],
        };

        // One tone asked (Premium): the three openers follow it.
        $tones = data_get($request->schema, 'properties.openers.items.properties.tone.enum', []);
        if (count($tones) === 1) {
            data_set($data, 'openers.*.tone', $tones[0]);
        }

        return new AiResponse(
            content: json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            model: self::MODEL,
            promptTokens: 700,
            completionTokens: 350,
        );
    }
}
