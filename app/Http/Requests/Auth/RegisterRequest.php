<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Concerns\HasUsernameRules;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class RegisterRequest extends FormRequest
{
    use HasUsernameRules;

    /**
     * Accounts created per day and per IP address. High enough for a classroom behind one
     * address, low enough that free accounts cannot burn the daily AI budget (D-003).
     */
    public const MAX_PER_DAY = 20;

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
     * Only accounts really created count: a typo never locks anyone out.
     *
     * @return list<callable>
     */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isEmpty() && RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_PER_DAY)) {
                $validator->errors()->add('email', 'Trop de comptes ont été créés depuis cette connexion. Réessaie demain.');
            }
        }];
    }

    public function countAccount(): void
    {
        RateLimiter::hit($this->throttleKey(), 86400);
    }

    /** The address itself is not kept in clear. */
    private function throttleKey(): string
    {
        return 'register:'.hash_hmac('sha256', (string) $this->ip(), (string) config('app.key'));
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
