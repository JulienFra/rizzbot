<?php

use Illuminate\Support\Facades\Route;

it('generates https urls behind the reverse proxy', function () {
    Route::get('/_test/url', fn () => url('/login'));

    $this->get('/_test/url', ['X-Forwarded-Proto' => 'https'])
        ->assertOk()
        ->assertSeeText('https://', false);
});

it('keeps http urls without the forwarded header', function () {
    Route::get('/_test/url', fn () => url('/login'));

    $this->get('/_test/url')
        ->assertOk()
        ->assertDontSeeText('https://', false);
});
