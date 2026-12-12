<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tier extends Model
{
    use HasFactory;

    public const FREE = 'free';

    public const PREMIUM = 'premium';

    protected $fillable = ['slug', 'name', 'price_cents', 'daily_training_quota', 'daily_opener_quota'];

    protected function casts(): array
    {
        return [
            'price_cents' => 'integer',
            'daily_training_quota' => 'integer',
            'daily_opener_quota' => 'integer',
        ];
    }

    /** @return HasMany<User, $this> */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public static function free(): ?self
    {
        return static::firstWhere('slug', self::FREE);
    }
}
