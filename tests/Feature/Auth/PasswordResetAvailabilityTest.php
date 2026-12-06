<?php

use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

it('hides the password reset routes when the feature is disabled', function () {
    config(['auth.password_reset_enabled' => false]);
    Notification::fake();
    $user = User::factory()->create();

    $this->get('/forgot-password')->assertNotFound();
    $this->post('/forgot-password', ['email' => $user->email])->assertNotFound();
    $this->get('/reset-password/some-token')->assertNotFound();
    $this->post('/reset-password', [])->assertNotFound();

    Notification::assertNothingSent();
});

it('hides the forgot password link on the login page when disabled', function () {
    config(['auth.password_reset_enabled' => false]);

    $this->get('/login')->assertInertia(
        fn (Assert $page) => $page->component('auth/Login')->where('canResetPassword', false)
    );
});

it('shows the forgot password link when enabled', function () {
    config(['auth.password_reset_enabled' => true]);

    $this->get('/login')->assertInertia(
        fn (Assert $page) => $page->where('canResetPassword', true)
    );
    $this->get('/forgot-password')->assertOk();
});
