<?php

namespace App\Http\Requests\Opener;

use App\Enums\OpenerTone;
use App\Enums\Platform;
use App\Rules\NoAiInstruction;
use App\Rules\NoInsult;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOpenerRequest extends FormRequest
{
    /** E-mail addresses and phone numbers: a match profile must not hold contact details. */
    private const NO_CONTACT = 'not_regex:/[^\s@]+@[^\s@]+\.[a-z]{2,}|(\+|0)[\d\s.\/-]{8,}\d/i';

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            // One word only, so that a full name cannot be typed (§5, F3).
            'nickname' => ['bail', 'required', 'string', 'max:40', 'regex:/^[\p{L}\p{M}\p{N}_’\'-]+$/u', new NoInsult],
            'platform' => ['bail', 'required', 'string', Rule::in(Platform::values())],
            // Premium only: a free user who adds the field by hand is refused.
            'tone' => ['bail', Rule::prohibitedIf(! $this->user()->isPremium()), 'nullable', 'string', Rule::in(OpenerTone::values())],
            'bio' => ['bail', 'nullable', 'required_without_all:interests,prompts', 'string', 'max:1000', self::NO_CONTACT, new NoAiInstruction],
            'interests' => ['nullable', 'array', 'max:10'],
            'interests.*' => ['bail', 'required', 'string', 'max:30', new NoAiInstruction],
            'prompts' => ['bail', 'nullable', 'string', 'max:1000', self::NO_CONTACT, new NoAiInstruction],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nickname.regex' => 'Un prénom ou un pseudo en un seul mot, jamais un nom complet.',
            'tone.prohibited' => 'Choisir le ton est réservé au palier Premium.',
            'bio.required_without_all' => 'Donne au moins une bio, un centre d’intérêt ou une réponse du profil.',
            'bio.not_regex' => 'Retire les coordonnées (e-mail, téléphone) avant d’envoyer.',
            'prompts.not_regex' => 'Retire les coordonnées (e-mail, téléphone) avant d’envoyer.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'nickname' => 'prénom ou pseudo',
            'platform' => 'application',
            'tone' => 'ton',
            'bio' => 'bio',
            'interests' => 'centres d’intérêt',
            'interests.*' => 'centre d’intérêt',
            'prompts' => 'réponses du profil',
        ];
    }
}
