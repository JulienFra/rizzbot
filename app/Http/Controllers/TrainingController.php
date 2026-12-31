<?php

namespace App\Http\Controllers;

use App\Enums\AiFeature;
use App\Enums\TrainingVerdict;
use App\Http\Requests\Training\StoreTrainingRequest;
use App\Models\AttemptScore;
use App\Models\Skill;
use App\Models\TrainingAttempt;
use App\Services\QuotaService;
use App\Services\Training\ScenarioPicker;
use App\Services\Training\TrainingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * F1, Rizz du jour.
 */
class TrainingController extends Controller
{
    public function index(Request $request, ScenarioPicker $picker, QuotaService $quota): Response
    {
        $user = $request->user();
        // A choice in the URL that is unknown or not allowed is simply ignored.
        $skill = $user->isPremium() && in_array($request->query('skill'), Skill::SLUGS, true) ? $request->query('skill') : null;
        $scenario = $picker->for($user, $skill);

        return Inertia::render('training/Index', [
            'scenario' => $scenario === null ? null : [
                'id' => $scenario->id,
                'title' => $scenario->title,
                'context' => $scenario->context,
                'difficulty' => $scenario->difficulty,
                'skill' => $scenario->skillFocus->name,
            ],
            'attempts' => $user->trainingAttempts()->with('scenario')->latest('id')->limit(10)->get()->map(fn (TrainingAttempt $a) => [
                'id' => $a->id,
                'title' => $a->scenario->title,
                'total' => $a->total_score,
                'played_on' => $a->played_on->toDateString(),
            ]),
            'skills' => Skill::orderBy('id')->get(['slug', 'name']),
            'chosenSkill' => $skill,
            'premium' => $user->isPremium(),
            'remaining' => $quota->remaining($user, AiFeature::Training),
            'demo' => config('ai.driver') === 'fake',
        ]);
    }

    public function store(StoreTrainingRequest $request, ScenarioPicker $picker, TrainingService $training): RedirectResponse
    {
        $scenario = $picker->for($request->user(), $request->validated('skill'));

        // The exercise is chosen by the server: another id means the page is out of date.
        if ($scenario === null || $scenario->id !== $request->integer('scenario_id')) {
            return back()->withInput()->withErrors(['ai' => 'L’exercice a changé entre-temps. Ta réponse est conservée : relis la nouvelle situation avant de l’envoyer.']);
        }

        $result = $training->play($request->user(), $scenario, $request->validated('answer'));

        if ($result instanceof TrainingVerdict) {
            return back()->withInput()->withErrors(['ai' => $result->refusal()]);
        }

        return to_route('training.show', $result);
    }

    public function show(TrainingAttempt $attempt): Response
    {
        Gate::authorize('view', $attempt);
        $attempt->load(['scenario', 'scores.skill']);

        return Inertia::render('training/Show', [
            'attempt' => [
                'title' => $attempt->scenario->title,
                'context' => $attempt->scenario->context,
                'answer' => $attempt->answer,
                'total' => $attempt->total_score,
                'strengths' => $attempt->strengths,
                'improvements' => $attempt->improvements,
                'improved_example' => $attempt->improved_example,
                'scores' => $attempt->scores->sortBy('skill_id')->values()->map(fn (AttemptScore $s) => [
                    'skill' => $s->skill->name,
                    'score' => $s->score,
                ]),
            ],
            'demo' => config('ai.driver') === 'fake',
        ]);
    }
}
