<?php

namespace App\Http\Requests\Admin;

use App\Enums\MatchGender;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveScenarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'title' => ['bail', 'required', 'string', 'max:100'],
            'context' => ['bail', 'required', 'string', 'max:1000'],
            'difficulty' => ['bail', 'required', 'integer', 'between:1,3'],
            'skill_focus_id' => ['bail', 'required', 'integer', 'exists:skills,id'],
            'match_gender' => ['bail', 'required', 'string', Rule::in(MatchGender::values())],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'title' => 'titre',
            'context' => 'situation',
            'difficulty' => 'difficulté',
            'skill_focus_id' => 'compétence',
            'match_gender' => 'interlocuteur',
            'is_active' => 'actif',
        ];
    }
}
