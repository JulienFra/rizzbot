<?php

namespace App\Http\Controllers;

use App\Enums\AiFeature;
use App\Enums\TrainingVerdict;
use App\Http\Requests\Training\StoreImproveRequest;
use App\Models\Skill;
use App\Services\QuotaService;
use App\Services\Training\ProgressStats;
use App\Services\Training\ScenarioPicker;
use App\Services\Training\TrainingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * "S'améliorer", Premium only: an extra exercise on the skill the user chooses.
 * It uses the same daily quota as the Rizz du jour and never changes it.
 */
class ImproveController extends Controller
{
    public function index(Request $request, ScenarioPicker $picker, QuotaService $quota, ProgressStats $stats): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isPremium()) {
            return to_route('pricing');
        }

        $averages = $stats->averages($user);
        $skills = Skill::orderBy('id')->get();
        // Without a valid choice: the weakest skill.
        $skill = $skills->firstWhere('slug', $request->query('skill')) ?? $skills->find(array_key_first($averages)) ?? $skills->first();

        return Inertia::render('training/Improve', [
            'scenario' => $picker->forSkill($user, $skill->slug)?->toExercise(),
            'skills' => $skills->map(fn (Skill $s) => [
                'slug' => $s->slug,
                'name' => $s->name,
                'average' => isset($averages[$s->id]) ? round($averages[$s->id], 1) : null,
            ]),
            'chosenSkill' => $skill->slug,
            'remaining' => $quota->remaining($user, AiFeature::Training),
            'demo' => config('ai.driver') === 'fake',
        ]);
    }

    public function store(StoreImproveRequest $request, ScenarioPicker $picker, TrainingService $training): RedirectResponse
    {
        $scenario = $picker->forSkill($request->user(), $request->validated('skill'));

        // Same rule as the Rizz du jour: the server chooses the exercise.
        if ($scenario === null || $scenario->id !== $request->integer('scenario_id')) {
            return back()->withInput()->withErrors(['ai' => 'L’exercice a changé entre-temps. Ta réponse est conservée : relis la nouvelle situation avant de l’envoyer.']);
        }

        $result = $training->play($request->user(), $scenario, $request->validated('answer'));

        if ($result instanceof TrainingVerdict) {
            return back()->withInput()->withErrors(['ai' => $result->refusal()]);
        }

        return to_route('training.show', $result);
    }
}
