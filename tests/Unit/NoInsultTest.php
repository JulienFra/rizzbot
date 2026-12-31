<?php

use App\Rules\NoInsult;

it('spots blatant insults, whatever the spelling', function (string $text) {
    expect(NoInsult::matches($text))->toBeTrue();
})->with(['Espèce de connard', 'CONNASSE va', 'c0nn4rd', 's@lope', 'Ta gueule un peu', "con\u{200B}nard", 'Sale chienne', 'va te faire voir', 'Suce-moi']);

it('lets respectful messages through', function (string $text) {
    expect(NoInsult::matches($text))->toBeFalse();
})->with([
    'Tonkotsu, sans négociation. Et toi ?',
    'Confiture ou Nutella ? Réponse disputée, je sais',
    'On se fait un concours de crêpes ?',
    'Je connais une bonne adresse à Salon, on y va à 5 ?',
    'Ta grosse valise rentre dans le train ?',
    'Ton chien et ta vache en peluche sont adorables',
]);
