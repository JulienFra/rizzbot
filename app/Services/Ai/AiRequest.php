<?php

namespace App\Services\Ai;

use App\Enums\AiFeature;

/**
 * What a feature asks the model. User text goes in $user only, between delimiters,
 * never in $system.
 */
final readonly class AiRequest
{
    /**
     * @param  array<string, mixed>  $schema  JSON schema sent as response_format
     * @param  array<string, mixed>  $rules  Laravel rules the decoded answer must pass
     */
    public function __construct(
        public AiFeature $feature,
        public string $system,
        public string $user,
        public string $schemaName,
        public array $schema,
        public array $rules,
        public float $temperature = 0.7,
        public int $maxTokens = 600,
    ) {}
}
