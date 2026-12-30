<?php

namespace App\Services\Training;

use App\Models\Scenario;
use App\Models\Skill;
use App\Models\TrainingAttempt;
use App\Models\User;
use App\Services\Ai\AiClient;
use Illuminate\Support\Facades\DB;

class TrainingService
{
    public function __construct(
        private readonly AiClient $ai,
        private readonly TrainingPrompt $prompt,
        private readonly ScoreCalculator $calculator,
    ) {}

    /**
     * Asks the coach, then stores the attempt with its five scores. Nothing is stored
     * when the AI fails. The total is computed here, never by the model (F1.4).
     * Null when the answer is not a message (injection, off topic): nothing is stored.
     */
    public function play(User $user, Scenario $scenario, string $answer): ?TrainingAttempt
    {
        $result = $this->ai->call($user, $this->prompt->build($scenario, $answer));

        if (! $result->data['is_message']) {
            return null;
        }

        $scores = array_map('intval', $result->data['scores']);

        return DB::transaction(function () use ($user, $scenario, $answer, $result, $scores) {
            $attempt = $user->trainingAttempts()->create([
                'scenario_id' => $scenario->id,
                'answer' => $answer,
                'total_score' => $this->calculator->total($scores, $this->calculator->weights()),
                'strengths' => $result->data['strengths'],
                'improvements' => $result->data['improvements'],
                'improved_example' => $result->data['improved_example'],
                'ai_call_id' => $result->call->id,
                'played_on' => now(config('ai.timezone'))->toDateString(),
            ]);

            foreach (Skill::pluck('id', 'slug') as $slug => $skillId) {
                $attempt->scores()->create(['skill_id' => $skillId, 'score' => $scores[$slug]]);
            }

            return $attempt;
        });
    }
}
