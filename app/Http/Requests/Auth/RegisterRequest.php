<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Concerns\HasUsernameRules;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    use HasUsernameRules;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalise before validating: the e-mail is case-insensitive.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower($this->input('email'))]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => $this->usernameRules(),
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'age_confirmed' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => 'pseudo'];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['age_confirmed.accepted' => 'RizzBot est réservé aux personnes de 18 ans ou plus : coche la case pour continuer.'];
    }
}
