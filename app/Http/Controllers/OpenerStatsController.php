<?php

namespace App\Http\Controllers;

use App\Services\Opener\OpenerStats;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OpenerStatsController extends Controller
{
    public function __invoke(Request $request, OpenerStats $stats): Response
    {
        return Inertia::render('openers/Stats', [
            'tones' => $stats->byTone($request->user()),
            'platforms' => $stats->byPlatform($request->user()),
        ]);
    }
}
