<?php

namespace App\Services\Training;

use App\Enums\TrainingVerdict;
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
     * The verdict when the answer is off topic or disrespectful: nothing is stored.
     */
    public function play(User $user, Scenario $scenario, string $answer): TrainingAttempt|TrainingVerdict
    {
        $result = $this->ai->call($user, $this->prompt->build($scenario, $answer));

        $verdict = TrainingVerdict::from($result->data['verdict']);

        if ($verdict !== TrainingVerdict::Scored) {
            return $verdict;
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
