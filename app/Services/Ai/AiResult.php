<?php

namespace App\Services\Ai;

use App\Models\AiCall;

/**
 * Validated answer and the journal line of the successful call.
 */
final readonly class AiResult
{
    /** @param array<string, mixed> $data */
    public function __construct(
        public array $data,
        public AiCall $call,
    ) {}
}
