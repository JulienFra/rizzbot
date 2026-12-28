<?php

namespace App\Http\Controllers;

use App\Enums\AiFeature;
use App\Services\QuotaService;
use App\Services\Training\ProgressStats;
use App\Services\Training\ScenarioPicker;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request, QuotaService $quota, ProgressStats $stats, ScenarioPicker $picker): Response
    {
        $user = $request->user();

        return Inertia::render('Dashboard', [
            'displayName' => $user->datingProfile->display_name,
            'tier' => $user->tier?->name,
            'scenario' => $picker->for($user)?->title,
            'quota' => [
                'training' => $quota->remaining($user, AiFeature::Training),
                'opener' => $quota->remaining($user, AiFeature::Opener),
            ],
            'summary' => $stats->summary($user),
            'weakest' => $stats->weakestSkill($user),
        ]);
    }
}
