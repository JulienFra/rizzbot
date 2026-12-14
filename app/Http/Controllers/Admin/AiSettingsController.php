<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AiErrorType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RunAiTestRequest;
use App\Http\Requests\Admin\UpdateSimulationRequest;
use App\Models\Setting;
use App\Services\Ai\AiClient;
use App\Services\Ai\DiagnosticRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AiSettingsController extends Controller
{
    public function edit(): Response
    {
        return Inertia::render('admin/AiSettings', [
            'simulation' => Setting::read(Setting::AI_SIMULATION, 'none'),
            'options' => [
                ['value' => 'none', 'label' => 'Aucune (fonctionnement normal)'],
                ...array_map(fn (AiErrorType $type) => ['value' => $type->value, 'label' => $type->label()], AiErrorType::cases()),
            ],
            'driver' => config('ai.driver'),
            'model' => config('ai.model'),
            'reply' => session('ai_reply'),
        ]);
    }

    public function update(UpdateSimulationRequest $request): RedirectResponse
    {
        Setting::write(Setting::AI_SIMULATION, $request->validated('simulation'));

        return back();
    }

    public function test(RunAiTestRequest $request, AiClient $ai): RedirectResponse
    {
        $result = $ai->call($request->user(), DiagnosticRequest::for($request->validated('message')));

        return back()->with('ai_reply', $result->data['reply']);
    }
}
