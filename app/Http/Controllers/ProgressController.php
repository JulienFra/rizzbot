<?php

namespace App\Http\Controllers;

use App\Services\Training\ProgressStats;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * F2, Mon évolution. Never calls the model.
 */
class ProgressController extends Controller
{
    public function __invoke(Request $request, ProgressStats $stats): Response
    {
        $user = $request->user();

        return Inertia::render('progress/Index', [
            'summary' => $stats->summary($user),
            'skills' => $stats->skills($user),
            'weakest' => $stats->weakestSkill($user),
            'today' => now(config('ai.timezone'))->toDateString(),
        ]);
    }
}
