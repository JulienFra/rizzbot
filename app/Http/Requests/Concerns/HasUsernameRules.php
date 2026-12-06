<?php

namespace App\Http\Requests\Concerns;

use App\Models\User;
use Closure;

/**
 * Server-side rules for the public username ("pseudo"), stored in users.name.
 *
 * Shared by registration and profile update, so the rule cannot be bypassed
 * by registering with a valid name and changing it afterwards.
 */
trait HasUsernameRules
{
    public const USERNAME_MIN = 3;

    public const USERNAME_MAX = 20;

    /** Names that could be mistaken for staff or the product itself. */
    public const RESERVED_USERNAMES = [
        'admin', 'administrateur', 'administrator', 'root', 'support',
        'moderateur', 'moderator', 'rizzbot', 'system', 'staff',
    ];

    /**
     * @return array<int, mixed>
     */
    protected function usernameRules(?int $ignoreUserId = null): array
    {
        return [
            // bail: stop at the first failure, so the closures below never run on
            // an array or an over-long value (name[]=x would otherwise crash with a 500).
            'bail',
            'required',
            'string',
            'min:'.self::USERNAME_MIN,
            'max:'.self::USERNAME_MAX,
            // ASCII letters, digits, "-" and "_" only: no spaces, no accents, no symbols.
            'alpha_dash:ascii',
            function (string $attribute, mixed $value, Closure $fail): void {
                if (is_string($value) && in_array(mb_strtolower($value), self::RESERVED_USERNAMES, true)) {
                    $fail('validation.username_reserved')->translate();
                }
            },
            // Case-insensitive uniqueness ("Julien" and "julien" are the same pseudo).
            // Backed by the users_name_lower_unique index.
            function (string $attribute, mixed $value, Closure $fail) use ($ignoreUserId): void {
                if (! is_string($value)) {
                    return;
                }

                $taken = User::query()
                    ->whereRaw('lower(name) = ?', [mb_strtolower($value)])
                    ->when($ignoreUserId, fn ($query) => $query->whereKeyNot($ignoreUserId))
                    ->exists();

                if ($taken) {
                    $fail('validation.unique')->translate();
                }
            },
        ];
    }
}
