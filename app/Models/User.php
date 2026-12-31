<?php

namespace App\Models;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'age_confirmed_at',
    ];

    /**
     * role and tier_id are never mass assignable: only the admin changes them.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'user',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'age_confirmed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // New accounts start on the free tier.
        static::creating(function (User $user) {
            $user->tier_id ??= Tier::free()?->id;
        });
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    public function isPremium(): bool
    {
        return $this->tier?->slug === Tier::PREMIUM;
    }

    /** @return BelongsTo<Tier, $this> */
    public function tier(): BelongsTo
    {
        return $this->belongsTo(Tier::class);
    }

    /** @return HasOne<DatingProfile, $this> */
    public function datingProfile(): HasOne
    {
        return $this->hasOne(DatingProfile::class);
    }

    /** @return HasMany<TrainingAttempt, $this> */
    public function trainingAttempts(): HasMany
    {
        return $this->hasMany(TrainingAttempt::class);
    }

    /** @return HasMany<MatchProfile, $this> */
    public function matchProfiles(): HasMany
    {
        return $this->hasMany(MatchProfile::class);
    }

    /** @return HasMany<AiCall, $this> */
    public function aiCalls(): HasMany
    {
        return $this->hasMany(AiCall::class);
    }
}
