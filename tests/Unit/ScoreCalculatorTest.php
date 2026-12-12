<?php

use App\Services\Training\ScoreCalculator;

$weights = ['humour' => 1, 'originalite' => 1, 'personnalisation' => 1, 'confiance' => 1, 'respect' => 2];

it('computes the weighted mean times ten', function () use ($weights) {
    $scores = ['humour' => 10, 'originalite' => 10, 'personnalisation' => 10, 'confiance' => 10, 'respect' => 10];

    expect((new ScoreCalculator)->total($scores, $weights))->toBe(100);
});

it('weighs respect double, so a funny but disrespectful answer stays low', function () use ($weights) {
    $scores = ['humour' => 10, 'originalite' => 8, 'personnalisation' => 6, 'confiance' => 8, 'respect' => 0];

    // (10 + 8 + 6 + 8 + 0 x 2) / 6 x 10 = 53.3
    expect((new ScoreCalculator)->total($scores, $weights))->toBe(53);
});

it('clamps scores to 0-10', function () use ($weights) {
    $scores = ['humour' => 99, 'originalite' => -5, 'personnalisation' => 10, 'confiance' => 10, 'respect' => 10];

    expect((new ScoreCalculator)->total($scores, $weights))->toBe(83);
});

it('refuses a missing skill', function () use ($weights) {
    (new ScoreCalculator)->total(['humour' => 5], $weights);
})->throws(InvalidArgumentException::class);
