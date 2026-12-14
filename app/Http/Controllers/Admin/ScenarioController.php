<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MatchGender;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveScenarioRequest;
use App\Models\Scenario;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ScenarioController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Scenarios', [
            'scenarios' => Scenario::withCount('attempts')->orderBy('difficulty')->orderBy('title')->get(),
            'skills' => Skill::orderBy('id')->get(['id', 'name']),
            'genders' => array_map(fn (MatchGender $g) => ['value' => $g->value, 'label' => $g->label()], MatchGender::cases()),
        ]);
    }

    public function store(SaveScenarioRequest $request): RedirectResponse
    {
        Scenario::create($request->validated());

        return back();
    }

    public function update(SaveScenarioRequest $request, Scenario $scenario): RedirectResponse
    {
        $scenario->update($request->validated());

        return back();
    }

    public function destroy(Scenario $scenario): RedirectResponse
    {
        if ($scenario->attempts()->exists()) {
            return back()->withErrors(['scenario' => 'Ce scénario a déjà été joué : désactive-le au lieu de le supprimer.']);
        }

        $scenario->delete();

        return back();
    }
}
