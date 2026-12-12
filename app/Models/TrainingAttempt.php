<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'scenario_id', 'answer', 'total_score', 'strengths', 'improvements', 'improved_example', 'ai_call_id', 'played_on',
    ];

    protected function casts(): array
    {
        return [
            'total_score' => 'integer',
            'strengths' => 'array',
            'improvements' => 'array',
            'played_on' => 'date',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Scenario, $this> */
    public function scenario(): BelongsTo
    {
        return $this->belongsTo(Scenario::class);
    }

    /** @return BelongsTo<AiCall, $this> */
    public function aiCall(): BelongsTo
    {
        return $this->belongsTo(AiCall::class);
    }

    /** @return HasMany<AttemptScore, $this> */
    public function scores(): HasMany
    {
        return $this->hasMany(AttemptScore::class);
    }
}
