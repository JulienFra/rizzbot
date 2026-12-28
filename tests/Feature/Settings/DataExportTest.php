<?php

use App\Models\AiCall;
use App\Models\MatchProfile;
use App\Models\Opener;
use App\Models\TrainingAttempt;
use App\Models\User;

it('downloads all the data of the user, and only theirs, without any secret', function () {
    $user = User::factory()->withProfile(['display_name' => 'Zebulon'])->create();
    $other = User::factory()->withProfile(['display_name' => 'Autrui'])->create();
    foreach ([[$user, 'à moi'], [$other, 'pas à moi']] as [$owner, $text]) {
        TrainingAttempt::factory()->for($owner)->create(['answer' => "Réponse {$text}"]);
        Opener::factory()->for(MatchProfile::factory()->for($owner)->create())->create(['message' => "Accroche {$text}"]);
        AiCall::factory()->for($owner)->create();
    }

    $response = $this->actingAs($user)->get('/settings/data')->assertOk()->assertDownload('rizzbot-mes-donnees.json');
    $json = $response->streamedContent();

    expect(json_decode($json, true))->toHaveKeys(['compte', 'profil', 'rizz_du_jour.0', 'matchs.0.accroches.0', 'appels_ia', 'sessions'])
        ->and($json)->toContain('Zebulon', 'Réponse à moi', 'Accroche à moi', $user->email)
        ->and($json)->not->toContain('Autrui', 'pas à moi', $other->email, $user->password);
});

it('needs an account', function () {
    $this->get('/settings/data')->assertRedirect('/login');
});
