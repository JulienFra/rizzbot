<?php

namespace App\Services\Training;

use App\Enums\AiFeature;
use App\Models\Scenario;
use App\Models\Skill;
use App\Services\Ai\AiRequest;

/**
 * Builds the request of F1 (§6.2). Only the scenario and the answer are sent: nothing
 * about the user, and never who they are looking for.
 */
class TrainingPrompt
{
    public function build(Scenario $scenario, string $answer): AiRequest
    {
        return new AiRequest(
            feature: AiFeature::Training,
            system: trim((string) file_get_contents(resource_path('prompts/training.md'))),
            user: "<situation>\n{$this->escape($scenario->context)}\n</situation>\n<reponse>\n{$this->escape($answer)}\n</reponse>",
            schemaName: 'training',
            schema: $this->schema(),
            rules: $this->rules(),
            // Lower than the openers: the same answer should get about the same scores.
            temperature: 0.3,
        );
    }

    /** User text must not be able to close its own delimiter. */
    private function escape(string $text): string
    {
        return str_replace(['<', '>'], ['‹', '›'], $text);
    }

    /** @return array<string, mixed> */
    private function schema(): array
    {
        $texts = ['type' => 'array', 'items' => ['type' => 'string']];

        return [
            'type' => 'object',
            'properties' => [
                'scores' => [
                    'type' => 'object',
                    'properties' => array_fill_keys(Skill::SLUGS, ['type' => 'integer']),
                    'required' => Skill::SLUGS,
                    'additionalProperties' => false,
                ],
                'strengths' => $texts,
                'improvements' => $texts,
                'improved_example' => ['type' => 'string'],
            ],
            'required' => ['scores', 'strengths', 'improvements', 'improved_example'],
            'additionalProperties' => false,
        ];
    }

    /** @return array<string, list<string>> */
    private function rules(): array
    {
        $rules = [
            'scores' => ['required', 'array'],
            'strengths' => ['required', 'array', 'min:1', 'max:3'],
            'strengths.*' => ['required', 'string', 'max:300'],
            'improvements' => ['required', 'array', 'min:1', 'max:3'],
            'improvements.*' => ['required', 'string', 'max:300'],
            'improved_example' => ['required', 'string', 'max:300'],
        ];

        foreach (Skill::SLUGS as $slug) {
            $rules["scores.{$slug}"] = ['required', 'integer', 'between:0,10'];
        }

        return $rules;
    }
}
