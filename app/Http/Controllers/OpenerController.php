<?php

namespace App\Http\Controllers;

use App\Enums\AiFeature;
use App\Enums\OpenerStatus;
use App\Enums\OpenerTone;
use App\Enums\Platform;
use App\Http\Requests\Opener\StoreOpenerRequest;
use App\Http\Requests\Opener\UpdateOpenerStatusRequest;
use App\Models\MatchProfile;
use App\Models\Opener;
use App\Services\Opener\OpenerService;
use App\Services\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class OpenerController extends Controller
{
    public function index(Request $request, QuotaService $quota): Response
    {
        $matches = $request->user()->matchProfiles()->where('expires_at', '>', now())->withCount('openers')->latest()->get();

        return Inertia::render('openers/Index', [
            'matches' => $matches->map(fn (MatchProfile $m) => [
                'id' => $m->id,
                'nickname' => $m->nickname,
                'platform' => $m->platform->label(),
                'openers' => $m->openers_count,
                'expires' => $m->expires_at->toDateString(),
            ]),
            'platforms' => array_map(fn (Platform $p) => ['value' => $p->value, 'label' => $p->label()], Platform::cases()),
            'tones' => array_map(fn (OpenerTone $t) => ['value' => $t->value, 'label' => $t->label()], OpenerTone::cases()),
            'premium' => $request->user()->isPremium(),
            'remaining' => $quota->remaining($request->user(), AiFeature::Opener),
            'demo' => config('ai.driver') === 'fake',
        ]);
    }

    public function store(StoreOpenerRequest $request, OpenerService $openers): RedirectResponse
    {
        $match = $openers->generate($request->user(), $request->safe()->except('tone'), $request->enum('tone', OpenerTone::class));

        if ($match === null) {
            return back()->withInput()->withErrors(['ai' => 'Le coach ne peut pas proposer d’accroche pour ce profil. Rien n’a été enregistré.']);
        }

        return to_route('openers.show', $match);
    }

    public function show(MatchProfile $matchProfile): Response
    {
        Gate::authorize('view', $matchProfile);

        return Inertia::render('openers/Show', [
            'match' => ['id' => $matchProfile->id, 'nickname' => $matchProfile->nickname, 'platform' => $matchProfile->platform->label()],
            'openers' => $matchProfile->openers()->orderBy('id')->get()->map(fn (Opener $o) => [
                'id' => $o->id,
                'message' => $o->message,
                'tone' => $o->tone->label(),
                'angle' => $o->angle,
                'status' => $o->status->value,
            ]),
            'demo' => config('ai.driver') === 'fake',
            'statuses' => array_map(fn (OpenerStatus $s) => ['value' => $s->value, 'label' => $s->label()], OpenerStatus::cases()),
        ]);
    }

    public function update(UpdateOpenerStatusRequest $request, Opener $opener): RedirectResponse
    {
        $opener->update($request->validated());

        return back();
    }

    public function destroy(MatchProfile $matchProfile): RedirectResponse
    {
        Gate::authorize('delete', $matchProfile);
        $matchProfile->delete();

        return to_route('openers.index');
    }
}
