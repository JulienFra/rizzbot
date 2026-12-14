<?php

namespace App\Services\Opener;

use App\Enums\AiFeature;
use App\Enums\OpenerTone;
use App\Models\DatingProfile;
use App\Services\Ai\AiRequest;
use Illuminate\Validation\Rule;

/**
 * Builds the request of F3 (§6.3). Sends the strict minimum: no name of the user,
 * no e-mail, no identifier, and never who they are looking for.
 */
class OpenerPrompt
{
    /** @param  array<string, mixed>  $match  Validated match profile */
    public function build(?DatingProfile $me, array $match): AiRequest
    {
        $mine = $me === null ? 'Profil non renseigné.' : $this->lines([
            'Âge' => $me->age,
            'Centres d’intérêt' => implode(', ', $me->interests ?? []),
            'Style d’humour' => $me->humor_style?->label(),
            'Ce que je cherche' => $me->goal?->label(),
            'Bio' => $me->bio,
        ]);

        $theirs = $this->lines([
            'Pseudo' => $match['nickname'],
            'Bio' => $match['bio'] ?? null,
            'Centres d’intérêt' => implode(', ', $match['interests'] ?? []),
            'Réponses du profil' => $match['prompts'] ?? null,
        ]);

        return new AiRequest(
            feature: AiFeature::Opener,
            system: trim((string) file_get_contents(resource_path('prompts/opener.md'))),
            user: "<mon_profil>\n{$mine}\n</mon_profil>\n<profil_match>\n{$theirs}\n</profil_match>",
            schemaName: 'openers',
            schema: $this->schema(),
            rules: $this->rules(),
        );
    }

    /** @param  array<string, mixed>  $values */
    private function lines(array $values): string
    {
        return collect($values)
            ->filter(fn ($value) => filled($value))
            // User text must not be able to close its own delimiter.
            ->map(fn ($value, $label) => "{$label} : ".str_replace(['<', '>'], ['‹', '›'], (string) $value))
            ->implode("\n");
    }

    /** @return array<string, mixed> */
    private function schema(): array
    {
        $text = ['type' => 'string'];

        return [
            'type' => 'object',
            'properties' => [
                'refused' => ['type' => 'boolean'],
                'refusal_reason' => ['type' => ['string', 'null']],
                'openers' => ['type' => 'array', 'items' => [
                    'type' => 'object',
                    'properties' => [
                        'message' => $text,
                        'tone' => ['type' => 'string', 'enum' => OpenerTone::values()],
                        'angle' => $text,
                    ],
                    'required' => ['message', 'tone', 'angle'],
                    'additionalProperties' => false,
                ]],
            ],
            'required' => ['refused', 'refusal_reason', 'openers'],
            'additionalProperties' => false,
        ];
    }

    /** @return array<string, list<mixed>> */
    private function rules(): array
    {
        $skip = 'exclude_if:refused,true';

        return [
            'refused' => ['required', 'boolean'],
            'openers' => [$skip, 'required', 'array', 'size:3'],
            'openers.*.message' => [$skip, 'required', 'string', 'max:300'],
            'openers.*.tone' => [$skip, 'required', 'distinct', Rule::in(OpenerTone::values())],
            'openers.*.angle' => [$skip, 'required', 'string', 'max:150'],
        ];
    }
}
