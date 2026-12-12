<?php

namespace App\Models;

use App\Enums\Goal;
use App\Enums\HumorStyle;
use App\Enums\LookingFor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatingProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'display_name', 'age', 'looking_for', 'looking_for_consent_at', 'interests', 'humor_style', 'bio', 'goal',
    ];

    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'looking_for' => LookingFor::class,
            'looking_for_consent_at' => 'datetime',
            'interests' => 'array',
            'humor_style' => HumorStyle::class,
            'goal' => Goal::class,
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
