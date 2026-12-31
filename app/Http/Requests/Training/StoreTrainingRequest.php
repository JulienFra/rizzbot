<?php

namespace App\Http\Requests\Training;

use App\Models\Skill;
use App\Rules\NoAiInstruction;
use App\Rules\NoInsult;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTrainingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'scenario_id' => ['bail', 'required', 'integer'],
            // Premium only: a free user who adds the field by hand is refused.
            'skill' => ['bail', Rule::prohibitedIf(! $this->user()->isPremium()), 'nullable', 'string', Rule::in(Skill::SLUGS)],
            'answer' => ['bail', 'required', 'string', 'min:10', 'max:500', new NoAiInstruction, new NoInsult],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['skill.prohibited' => 'Choisir la compétence est réservé au palier Premium.'];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['answer' => 'réponse', 'scenario_id' => 'exercice', 'skill' => 'compétence'];
    }
}
