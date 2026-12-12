<?php

use App\Enums\LookingFor;
use App\Enums\MatchGender;
use App\Models\Scenario;

it('only offers scenarios that fit who the user wants to talk to', function (LookingFor $lookingFor, array $expected) {
    Scenario::factory()->create(['title' => 'woman', 'match_gender' => MatchGender::Woman]);
    Scenario::factory()->create(['title' => 'man', 'match_gender' => MatchGender::Man]);
    Scenario::factory()->create(['title' => 'any', 'match_gender' => MatchGender::Any]);
    Scenario::factory()->inactive()->create(['title' => 'inactive', 'match_gender' => MatchGender::Any]);

    $titles = Scenario::active()->forLookingFor($lookingFor)->orderBy('title')->pluck('title')->all();

    expect($titles)->toBe($expected);
})->with([
    'women' => [LookingFor::Women, ['any', 'woman']],
    'men' => [LookingFor::Men, ['any', 'man']],
    'everyone' => [LookingFor::Everyone, ['any', 'man', 'woman']],
]);
