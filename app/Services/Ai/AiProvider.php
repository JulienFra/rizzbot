<?php

namespace App\Services\Ai;

interface AiProvider
{
    /** @throws AiException */
    public function complete(AiRequest $request): AiResponse;
}
