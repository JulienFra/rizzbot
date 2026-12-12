<?php

namespace App\Models;

use App\Enums\Platform;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Profile of a match pasted by the user: third-party data, deleted after 30 days
 * with its openers (cascade). Pruned daily by model:prune (routes/console.php).
 */
class MatchProfile extends Model
{
    use HasFactory, Prunable;

    public const RETENTION_DAYS = 30;

    protected $fillable = ['nickname', 'platform', 'bio', 'interests', 'prompts', 'expires_at'];

    protected function casts(): array
    {
        return [
            'platform' => Platform::class,
            'interests' => 'array',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (MatchProfile $profile) {
            $profile->expires_at ??= now()->addDays(self::RETENTION_DAYS);
        });
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Opener, $this> */
    public function openers(): HasMany
    {
        return $this->hasMany(Opener::class);
    }

    /** @return Builder<MatchProfile> */
    public function prunable(): Builder
    {
        return static::where('expires_at', '<=', now());
    }
}
