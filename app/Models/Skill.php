<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skill extends Model
{
    use HasFactory;

    /** The five skills scored by the model, in the order of the JSON schema (§6.2). */
    public const SLUGS = ['humour', 'originalite', 'personnalisation', 'confiance', 'respect'];

    protected $fillable = ['slug', 'name', 'description', 'weight'];

    protected function casts(): array
    {
        return ['weight' => 'integer'];
    }

    /** @return HasMany<AttemptScore, $this> */
    public function scores(): HasMany
    {
        return $this->hasMany(AttemptScore::class);
    }
}
