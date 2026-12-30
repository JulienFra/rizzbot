<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AiErrorType;
use App\Enums\AiFeature;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListAiCallsRequest;
use App\Models\AiCall;
use App\Models\User;
use App\Services\Ai\FakeAiProvider;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Journal of the calls to the model, one line per call (O4). The texts are never stored.
 */
class AiCallController extends Controller
{
    private const PER_PAGE = 25;

    public function __invoke(ListAiCallsRequest $request): Response
    {
        $filters = $request->filters();
        $options = fn (array $cases) => array_map(fn ($c) => ['value' => $c->value, 'label' => $c->label()], $cases);

        return Inertia::render('admin/Calls', [
            'calls' => fn () => $this->query($filters)->paginate(self::PER_PAGE)->withQueryString()->through(fn (AiCall $call) => [
                'id' => $call->id,
                'at' => $call->created_at->toIso8601String(),
                'user' => $call->user?->name,
                'feature' => $call->feature->label(),
                'model' => $call->model,
                'fake' => $call->model === FakeAiProvider::MODEL,
                'prompt_tokens' => $call->prompt_tokens,
                'completion_tokens' => $call->completion_tokens,
                'cost_usd' => (float) $call->cost_usd,
                'duration_ms' => $call->duration_ms,
                'error' => $call->success ? null : ($call->error_type?->label() ?? 'Échec'),
            ]),
            'filters' => $filters,
            'users' => fn () => User::has('aiCalls')->orderBy('name')->get(['id', 'name'])->map->only(['id', 'name']),
            'features' => $options(AiFeature::cases()),
            'errorTypes' => $options(AiErrorType::cases()),
        ]);
    }

    /**
     * @param  array{user: int|null, feature: string|null, result: string|null}  $filters
     * @return Builder<AiCall>
     */
    private function query(array $filters): Builder
    {
        return AiCall::query()->with('user')
            ->when($filters['user'], fn (Builder $q, int $id) => $q->where('user_id', $id))
            ->when($filters['feature'], fn (Builder $q, string $feature) => $q->where('feature', $feature))
            ->when($filters['result'], fn (Builder $q, string $result) => match ($result) {
                'success' => $q->where('success', true),
                'failed' => $q->where('success', false),
                default => $q->where('error_type', $result),
            })
            ->latest('created_at')->latest('id');
    }
}
