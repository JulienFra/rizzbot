<?php

namespace App\Http\Controllers;

use App\Enums\Goal;
use App\Enums\HumorStyle;
use App\Enums\LookingFor;
use App\Http\Requests\Onboarding\SaveDatingProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Creates the DatingProfile after registration, and edits it later.
 */
class OnboardingController extends Controller
{
    public function edit(Request $request): Response
    {
        $profile = $request->user()->datingProfile()->first();
        $options = fn (array $cases) => array_map(fn ($c) => ['value' => $c->value, 'label' => $c->label()], $cases);

        return Inertia::render('onboarding/Edit', [
            'profile' => $profile === null ? null : [
                'display_name' => $profile->display_name,
                'age' => $profile->age,
                'looking_for' => $profile->looking_for->value,
                'looking_for_consent' => $profile->looking_for_consent_at !== null,
                'interests' => $profile->interests,
                'humor_style' => $profile->humor_style->value,
                'bio' => $profile->bio,
                'goal' => $profile->goal->value,
            ],
            'lookingFor' => $options(LookingFor::cases()),
            'humorStyles' => $options(HumorStyle::cases()),
            'goals' => $options(Goal::cases()),
        ]);
    }

    public function update(SaveDatingProfileRequest $request): RedirectResponse
    {
        $request->user()->datingProfile()->updateOrCreate([], $request->profile());

        return redirect()->intended(route('dashboard'));
    }
}
