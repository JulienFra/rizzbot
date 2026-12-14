<?php

return [

    /* openrouter | fake. Tests and local development always use fake. */
    'driver' => env('AI_DRIVER', 'fake'),

    'api_key' => env('OPENROUTER_API_KEY'),
    'url' => 'https://openrouter.ai/api/v1/chat/completions',

    /* OpenRouter slug, never hard-coded. */
    'model' => env('AI_MODEL'),

    'timeout' => (int) env('AI_TIMEOUT', 20),

    /* Extra attempts when the answer is unusable (O5). */
    'max_retries' => (int) env('AI_MAX_RETRIES', 1),

    /* Budget guards (D-003): the key is capped at 1 EUR for the whole project. */
    'daily_budget_usd' => (float) env('AI_DAILY_BUDGET_USD', 0.03),
    'total_budget_usd' => (float) env('AI_TOTAL_BUDGET_USD', 0.95),
    'eur_per_usd' => (float) env('AI_EUR_PER_USD', 0.92),
    'key_cap_eur' => 1.0,

    /* Fallback prices per million tokens, used when usage.cost is missing. */
    'price_input_per_m' => (float) env('AI_PRICE_INPUT_PER_M', 0),
    'price_output_per_m' => (float) env('AI_PRICE_OUTPUT_PER_M', 0),

    /* AI requests per minute and per user. */
    'rate_per_minute' => 5,

    /* Day boundary of quotas and daily budget. */
    'timezone' => 'Europe/Brussels',

];
