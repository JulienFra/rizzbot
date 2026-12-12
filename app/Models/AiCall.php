<?php

namespace App\Models;

use App\Enums\AiErrorType;
use App\Enums\AiFeature;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One call to the model (O4), logged on success and on failure.
 * Never holds the prompt nor the answer (legal page, issue #9).
 */
class AiCall extends Model
{
    use HasFactory, MassPrunable;

    /** Kept 12 months at most (legal page). */
    public const RETENTION_MONTHS = 12;

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'feature', 'model', 'prompt_tokens', 'completion_tokens', 'cost_usd', 'duration_ms', 'success', 'error_type',
    ];

    protected function casts(): array
    {
        return [
            'feature' => AiFeature::class,
            'prompt_tokens' => 'integer',
            'completion_tokens' => 'integer',
            'cost_usd' => 'decimal:6',
            'duration_ms' => 'integer',
            'success' => 'boolean',
            'error_type' => AiErrorType::class,
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return Builder<AiCall> */
    public function prunable(): Builder
    {
        return static::where('created_at', '<', now()->subMonths(self::RETENTION_MONTHS));
    }
}
