<?php

namespace App\Models;

use App\Enums\LookingFor;
use App\Enums\MatchGender;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scenario extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'context', 'difficulty', 'skill_focus_id', 'match_gender', 'is_active'];

    protected function casts(): array
    {
        return [
            'difficulty' => 'integer',
            'match_gender' => MatchGender::class,
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Skill, $this> */
    public function skillFocus(): BelongsTo
    {
        return $this->belongsTo(Skill::class, 'skill_focus_id');
    }

    /**
     * What the exercise pages show.
     *
     * @return array{id: int, title: string, context: string, difficulty: int, skill: string}
     */
    public function toExercise(): array
    {
        return [...$this->only(['id', 'title', 'context', 'difficulty']), 'skill' => $this->skillFocus->name];
    }

    /** @return HasMany<TrainingAttempt, $this> */
    public function attempts(): HasMany
    {
        return $this->hasMany(TrainingAttempt::class);
    }

    /** @param  Builder<Scenario>  $query */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Scenarios that fit who the user wants to practice talking to.
     *
     * @param  Builder<Scenario>  $query
     */
    public function scopeForLookingFor(Builder $query, LookingFor $lookingFor): void
    {
        $query->whereIn('match_gender', array_map(fn (MatchGender $g) => $g->value, $lookingFor->matchGenders()));
    }
}
