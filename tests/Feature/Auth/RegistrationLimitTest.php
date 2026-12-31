<?php

use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/** Registers as a visitor behind the reverse proxy, which appends the real address. */
function registerFrom(string $forwardedFor, int $n, array $override = [])
{
    Auth::logout();

    return test()->withHeaders(['X-Forwarded-For' => $forwardedFor])->post('/register', [
        'name' => "user_{$n}",
        'email' => "user{$n}@example.test",
        'password' => 'un-mot-de-passe',
        'password_confirmation' => 'un-mot-de-passe',
        'age_confirmed' => true,
        ...$override,
    ]);
}

it('limits the accounts created per address and per day', function () {
    foreach (range(1, RegisterRequest::MAX_PER_DAY) as $n) {
        registerFrom('203.0.113.7', $n)->assertSessionHasNoErrors();
    }

    registerFrom('203.0.113.7', 100)->assertSessionHasErrors('email');
    // A forged header does not help: only the address added by our proxy counts.
    registerFrom('198.51.100.1, 203.0.113.7', 101)->assertSessionHasErrors('email');
    expect(User::count())->toBe(RegisterRequest::MAX_PER_DAY);

    // Someone else is not affected, and the limit ends after a day.
    registerFrom('203.0.113.8', 102)->assertSessionHasNoErrors();
    $this->travel(25)->hours();
    registerFrom('203.0.113.7', 103)->assertSessionHasNoErrors();
});

it('does not count failed registrations', function () {
    foreach (range(1, RegisterRequest::MAX_PER_DAY + 1) as $n) {
        registerFrom('203.0.113.7', $n, ['password_confirmation' => 'autre'])->assertSessionHasErrors('password');
    }

    registerFrom('203.0.113.7', 50)->assertSessionHasNoErrors();
});
