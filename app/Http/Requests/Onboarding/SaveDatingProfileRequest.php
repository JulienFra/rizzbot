<?php

namespace App\Http\Requests\Onboarding;

use App\Enums\Goal;
use App\Enums\HumorStyle;
use App\Enums\LookingFor;
use App\Rules\NoAiInstruction;
use App\Rules\NoInsult;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveDatingProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'display_name' => ['bail', 'required', 'string', 'max:40'],
            'age' => ['bail', 'required', 'integer', 'min:18', 'max:99'],
            'looking_for' => ['bail', 'required', 'string', Rule::in(LookingFor::values())],
            // May reveal sexual orientation (GDPR art. 9): explicit consent, unless the
            // user keeps the neutral choice.
            'looking_for_consent' => [Rule::when($this->needsConsent(), ['accepted'], ['nullable', 'boolean'])],
            'interests' => ['bail', 'required', 'array', 'min:3', 'max:10'],
            'interests.*' => ['bail', 'required', 'string', 'max:30', 'distinct:ignore_case', new NoAiInstruction, new NoInsult],
            'humor_style' => ['bail', 'required', 'string', Rule::in(HumorStyle::values())],
            'bio' => ['bail', 'nullable', 'string', 'max:500', new NoAiInstruction, new NoInsult],
            'goal' => ['bail', 'required', 'string', Rule::in(Goal::values())],
        ];
    }

    public function needsConsent(): bool
    {
        return in_array($this->input('looking_for'), [LookingFor::Women->value, LookingFor::Men->value], true);
    }

    /**
     * Attributes of the DatingProfile. Going back to the neutral choice withdraws the consent.
     *
     * @return array<string, mixed>
     */
    public function profile(): array
    {
        return [
            ...$this->safe()->except('looking_for_consent'),
            'looking_for_consent_at' => $this->needsConsent() ? now() : null,
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'age.min' => 'RizzBot est réservé aux personnes de 18 ans ou plus.',
            'looking_for_consent.accepted' => 'Coche la case pour enregistrer ce choix, ou choisis « Tout le monde ».',
            'interests.required' => 'Donne au moins 3 centres d’intérêt, séparés par des virgules.',
            'interests.min' => 'Donne au moins 3 centres d’intérêt, séparés par des virgules.',
            'interests.max' => 'Pas plus de 10 centres d’intérêt.',
            'interests.*.distinct' => 'Tu as donné deux fois le même centre d’intérêt.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'display_name' => 'prénom',
            'age' => 'âge',
            'looking_for' => 'personnes à qui parler',
            'interests' => 'centres d’intérêt',
            'interests.*' => 'centre d’intérêt',
            'humor_style' => 'style d’humour',
            'bio' => 'bio',
            'goal' => 'objectif',
        ];
    }
}
