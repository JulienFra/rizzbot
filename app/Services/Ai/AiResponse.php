<?php

namespace App\Services\Ai;

/**
 * Raw answer of a provider, before validation. Untrusted.
 */
final readonly class AiResponse
{
    public function __construct(
        public string $content,
        public string $model,
        public int $promptTokens = 0,
        public int $completionTokens = 0,
        public float $costUsd = 0.0,
    ) {}
}
