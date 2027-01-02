<?php

namespace App\Http\Requests\Training;

use App\Models\Skill;
use Illuminate\Validation\Rule;

class StoreImproveRequest extends StoreTrainingRequest
{
    /** Premium only, checked here and not only by hiding the tab. */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isPremium();
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return ['skill' => ['bail', 'required', 'string', Rule::in(Skill::SLUGS)], ...parent::rules()];
    }
}
