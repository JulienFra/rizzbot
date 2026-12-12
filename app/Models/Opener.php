<?php

namespace App\Models;

use App\Enums\OpenerStatus;
use App\Enums\OpenerTone;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Opener extends Model
{
    use HasFactory;

    protected $fillable = ['message', 'tone', 'angle', 'status', 'ai_call_id'];

    protected $attributes = ['status' => 'proposed'];

    protected function casts(): array
    {
        return [
            'tone' => OpenerTone::class,
            'status' => OpenerStatus::class,
        ];
    }

    /** @return BelongsTo<MatchProfile, $this> */
    public function matchProfile(): BelongsTo
    {
        return $this->belongsTo(MatchProfile::class);
    }

    /** @return BelongsTo<AiCall, $this> */
    public function aiCall(): BelongsTo
    {
        return $this->belongsTo(AiCall::class);
    }
}
