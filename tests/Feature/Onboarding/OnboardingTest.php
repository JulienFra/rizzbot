<?php

use App\Enums\LookingFor;
use App\Models\DatingProfile;
use App\Models\User;

beforeEach(fn () => $this->withoutVite());

function profileInput(array $override = []): array
{
    return [
        'display_name' => 'Zoé',
        'age' => 24,
        'looking_for' => 'everyone',
        'looking_for_consent' => false,
        'interests' => ['escalade', 'cuisine', 'cinéma'],
        'humor_style' => 'dry',
        'bio' => 'Fan de ramen.',
        'goal' => 'serious',
        ...$override,
    ];
}

it('refuses a registration without the 18+ box, even when the browser check is removed', function (array $input) {
    $this->post('/register', [
        'name' => 'zoe_24', 'email' => 'zoe@example.test', 'password' => 'mot-de-passe', 'password_confirmation' => 'mot-de-passe', ...$input,
    ])->assertSessionHasErrors('age_confirmed');

    expect(User::count())->toBe(0);
})->with(['missing' => [[]], 'false' => [['age_confirmed' => false]], 'array' => [['age_confirmed' => ['x']]]]);

it('stores when the age was confirmed, then sends the new user to the onboarding', function () {
    $this->post('/register', [
        'name' => 'zoe_24', 'email' => 'zoe@example.test', 'password' => 'mot-de-passe', 'password_confirmation' => 'mot-de-passe', 'age_confirmed' => true,
    ])->assertRedirect('/dashboard');

    expect(User::sole()->age_confirmed_at)->not->toBeNull();
    $this->get('/dashboard')->assertRedirect('/onboarding');
});

it('blocks the features until the profile exists, but not the settings nor the legal page', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/openers')->assertRedirect('/onboarding');
    $this->post('/openers', [])->assertRedirect('/onboarding');
    $this->get('/onboarding')->assertOk();
    $this->get('/settings/profile')->assertOk();
    $this->get('/legal')->assertOk();
});

it('creates the profile and returns to the page first asked for', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->get('/openers');

    $this->put('/onboarding', profileInput())->assertSessionHasNoErrors()->assertRedirect('/openers');

    $profile = $user->datingProfile()->sole();
    expect($profile->display_name)->toBe('Zoé')
        ->and($profile->looking_for)->toBe(LookingFor::Everyone)
        ->and($profile->looking_for_consent_at)->toBeNull();
});

it('validates every field on the server', function (array $input, string $field) {
    $this->actingAs(User::factory()->create())->put('/onboarding', profileInput($input))->assertSessionHasErrors($field);

    expect(DatingProfile::count())->toBe(0);
})->with([
    'minor' => [['age' => 17], 'age'],
    'age as text' => [['age' => 'vingt'], 'age'],
    'no name' => [['display_name' => ''], 'display_name'],
    'array as name' => [['display_name' => ['x']], 'display_name'],
    'unknown preference' => [['looking_for' => 'robots'], 'looking_for'],
    'array as preference' => [['looking_for' => ['women']], 'looking_for'],
    'two interests' => [['interests' => ['a', 'b']], 'interests'],
    'eleven interests' => [['interests' => range(1, 11)], 'interests'],
    'same interest twice' => [['interests' => ['Yoga', 'yoga', 'jazz']], 'interests.0'],
    'long bio' => [['bio' => str_repeat('a', 501)], 'bio'],
    'unknown humour' => [['humor_style' => 'x'], 'humor_style'],
    'unknown goal' => [['goal' => 'x'], 'goal'],
]);

// GDPR art. 9: who someone wants to date may reveal their sexual orientation.
it('needs an explicit consent for a precise preference', function (string $choice) {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->put('/onboarding', profileInput(['looking_for' => $choice]))->assertSessionHasErrors('looking_for_consent');
    expect(DatingProfile::count())->toBe(0);

    $this->put('/onboarding', profileInput(['looking_for' => $choice, 'looking_for_consent' => true]))->assertSessionHasNoErrors();
    expect($user->datingProfile()->sole()->looking_for_consent_at)->not->toBeNull();
})->with(['women', 'men']);

it('withdraws the consent when the user goes back to the neutral choice', function () {
    $user = User::factory()->withProfile(['looking_for' => LookingFor::Men])->create();

    $this->actingAs($user)->put('/onboarding', profileInput(['looking_for_consent' => true]))->assertSessionHasNoErrors();

    $profile = $user->datingProfile()->sole();
    expect($profile->looking_for)->toBe(LookingFor::Everyone)->and($profile->looking_for_consent_at)->toBeNull();
});
