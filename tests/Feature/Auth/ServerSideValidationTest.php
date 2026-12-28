<?php

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/*
| These tests post directly to the server, as if the HTML attributes
| (required, type="email", pattern, maxlength) had been removed in the browser.
*/

function validRegistration(array $overrides = []): array
{
    return array_merge([
        'name' => 'julien_42',
        'email' => 'julien@example.com',
        'password' => 'password-solide',
        'password_confirmation' => 'password-solide',
        'age_confirmed' => true,
    ], $overrides);
}

// ---------------------------------------------------------------- register

it('rejects a registration with every field missing', function () {
    $this->post('/register', [])
        ->assertSessionHasErrors(['name', 'email', 'password']);

    expect(User::count())->toBe(0);
    $this->assertGuest();
});

it('rejects an invalid pseudo', function (mixed $name) {
    $this->post('/register', validRegistration(['name' => $name]))
        ->assertSessionHasErrors('name');

    expect(User::count())->toBe(0);
})->with([
    'too short' => 'ab',
    'too long' => str_repeat('a', 21),
    'space inside' => 'julien fra',
    'accent' => 'élodie',
    'symbol' => 'julien!',
    'html' => '<script>',
    'emoji' => 'rizz😎',
    'reserved' => 'admin',
    'reserved, other case' => 'RizzBot',
    'array instead of string' => [['julien']],
]);

it('accepts a valid pseudo', function (string $name) {
    $this->post('/register', validRegistration(['name' => $name]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    expect(User::firstWhere('email', 'julien@example.com')->name)->toBe($name);
})->with(['julien_42', 'Jo-Hn', 'abc', str_repeat('z', 20)]);

it('trims surrounding spaces from the pseudo', function () {
    $this->post('/register', validRegistration(['name' => '  julien_42  ']))
        ->assertSessionHasNoErrors();

    expect(User::first()->name)->toBe('julien_42');
});

it('refuses a pseudo already taken, whatever the case', function () {
    User::factory()->create(['name' => 'Julien']);

    $this->post('/register', validRegistration(['name' => 'jULIEN']))
        ->assertSessionHasErrors('name');

    expect(User::count())->toBe(1);
});

it('rejects an invalid e-mail and stores e-mails in lowercase', function () {
    $this->post('/register', validRegistration(['email' => 'pas-un-email']))
        ->assertSessionHasErrors('email');

    $this->post('/register', validRegistration(['email' => 'Julien@Example.COM']))
        ->assertSessionHasNoErrors();

    expect(User::first()->email)->toBe('julien@example.com');
});

it('refuses an e-mail already used with another case', function () {
    User::factory()->create(['email' => 'julien@example.com']);

    $this->post('/register', validRegistration(['email' => 'JULIEN@example.com']))
        ->assertSessionHasErrors('email');
});

it('enforces the password rules', function (array $passwords) {
    $this->post('/register', validRegistration($passwords))
        ->assertSessionHasErrors('password');
})->with([
    'too short' => [['password' => 'court', 'password_confirmation' => 'court']],
    'too long' => [['password' => str_repeat('a', 73), 'password_confirmation' => str_repeat('a', 73)]],
    'confirmation mismatch' => [['password_confirmation' => 'autre-chose']],
]);

it('ignores fields that are not part of the form (mass assignment)', function () {
    $this->post('/register', validRegistration([
        'email_verified_at' => '2000-01-01 00:00:00',
        'id' => 999,
    ]))->assertSessionHasNoErrors();

    $user = User::first();
    expect($user->id)->not->toBe(999)
        ->and($user->email_verified_at)->toBeNull();
});

// ---------------------------------------------------------------- database

it('blocks duplicate pseudos at the database level too', function () {
    User::factory()->create(['name' => 'Julien']);

    expect(fn () => DB::table('users')->insert([
        'name' => 'julien',
        'email' => 'autre@example.com',
        'password' => 'x',
    ]))->toThrow(QueryException::class);
});

// ---------------------------------------------------------------- login

it('rejects a login with every field missing', function () {
    $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
    $this->assertGuest();
});

it('rejects malformed login input without crashing', function (array $input) {
    $this->post('/login', $input)->assertSessionHasErrors();
    $this->assertGuest();
})->with([
    'not an e-mail' => [['email' => 'julien', 'password' => 'password']],
    'array e-mail' => [['email' => ['a@b.c'], 'password' => 'password']],
    'array password' => [['email' => 'a@b.c', 'password' => ['x']]],
    'huge password' => [['email' => 'a@b.c', 'password' => str_repeat('a', 256)]],
]);

it('logs in with the e-mail typed in another case', function () {
    $user = User::factory()->create(['email' => 'julien@example.com']);

    $this->post('/login', ['email' => ' Julien@Example.com ', 'password' => 'password'])
        ->assertSessionHasNoErrors();

    $this->assertAuthenticatedAs($user);
});

// ---------------------------------------------------------------- profile

it('applies the pseudo rules on profile update too', function () {
    User::factory()->create(['name' => 'deja_pris']);
    $user = User::factory()->create(['name' => 'julien_42']);

    $this->actingAs($user)
        ->patch('/settings/profile', ['name' => 'avec espace', 'email' => $user->email])
        ->assertSessionHasErrors('name');

    $this->actingAs($user)
        ->patch('/settings/profile', ['name' => 'DEJA_PRIS', 'email' => $user->email])
        ->assertSessionHasErrors('name');

    expect($user->fresh()->name)->toBe('julien_42');
});

it('lets a user keep their own pseudo or change its case', function () {
    $user = User::factory()->create(['name' => 'julien_42']);

    $this->actingAs($user)
        ->patch('/settings/profile', ['name' => 'Julien_42', 'email' => $user->email])
        ->assertSessionHasNoErrors();

    expect($user->fresh()->name)->toBe('Julien_42');
});
