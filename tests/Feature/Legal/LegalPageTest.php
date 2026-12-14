<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

test('the legal page is public', function () {
    $this->get('/legal')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Legal')
            ->where('legal.contactEmails', ['julien.francis@ifosup.wavre.be', 'florentin.muraille@ifosup.wavre.be'])
            ->has('legal.editors')
            ->has('legal.host'));
});

test('the legal page is reachable when logged in', function () {
    $this->actingAs(User::factory()->create())->get('/legal')->assertOk();
});

test('deleting an account deletes all its sessions', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    foreach ([[$user->id, 'a'], [$user->id, 'b'], [$other->id, 'c']] as [$userId, $id]) {
        DB::table('sessions')->insert([
            'id' => $id, 'user_id' => $userId, 'ip_address' => '203.0.113.1',
            'user_agent' => 'test', 'payload' => '', 'last_activity' => time(),
        ]);
    }

    $user->delete();

    expect(DB::table('sessions')->where('user_id', $user->id)->count())->toBe(0)
        ->and(DB::table('sessions')->where('user_id', $other->id)->count())->toBe(1);
});

// The legal page lists the cookies set by the site. If this test fails,
// update resources/js/lib/legal-content.ts and docs/fiche-legale.md (question 2).
test('logging in with remember me sets only the cookies listed on the legal page', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', ['email' => $user->email, 'password' => 'password', 'remember' => true]);

    $names = collect($response->headers->getCookies())->map->getName()->sort()->values()->all();
    $remember = collect($names)->first(fn ($n) => str_starts_with($n, 'remember_web_'));

    expect($names)->toEqual(collect([config('session.cookie'), 'XSRF-TOKEN', $remember])->sort()->values()->all())
        ->and($remember)->not->toBeNull();
});

test('logging in without remember me sets no remember cookie', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', ['email' => $user->email, 'password' => 'password']);

    $names = collect($response->headers->getCookies())->map->getName();
    expect($names->contains(fn ($n) => str_starts_with($n, 'remember_web_')))->toBeFalse();
});

test('LEGAL_CONTACT_EMAIL can list several addresses', function () {
    // env() reads $_ENV / $_SERVER (putenv() alone is not seen on Linux).
    $_ENV['LEGAL_CONTACT_EMAIL'] = $_SERVER['LEGAL_CONTACT_EMAIL'] = 'a@example.test, b@example.test';
    try {
        $config = require config_path('legal.php');
    } finally {
        unset($_ENV['LEGAL_CONTACT_EMAIL'], $_SERVER['LEGAL_CONTACT_EMAIL']);
    }

    expect($config['contact_emails'])->toBe(['a@example.test', 'b@example.test']);
});
