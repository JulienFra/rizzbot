<?php

namespace App\Console\Commands;

use App\Enums\AiFeature;
use App\Enums\OpenerTone;
use App\Enums\Role;
use App\Models\AiCall;
use App\Models\Scenario;
use App\Models\User;
use App\Services\Ai\AiClient;
use App\Services\Ai\AiException;
use App\Services\Ai\AiRequest;
use App\Services\Opener\OpenerPrompt;
use App\Services\Training\TrainingPrompt;
use Closure;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Compares models on fixed reference cases (§6.1 and §10.4): success, expected
 * refusal, cost and latency, plus the texts for a human quality judgement.
 *
 * Calls go through AiClient (budget, journal). They are journaled as "diagnostic":
 * no user quota, and left out of the average costs.
 */
class AiEval extends Command
{
    protected $signature = 'ai:eval {models?* : OpenRouter slugs, AI_MODEL if none} {--output= : Report file}';

    protected $description = 'Run the reference cases against one or several models and write a comparison report';

    public function handle(AiClient $ai, OpenerPrompt $openers, TrainingPrompt $training): int
    {
        $admin = User::where('role', Role::Admin)->first();

        if ($admin === null) {
            $this->error('No administrator account: the calls must be journaled for a user.');

            return self::FAILURE;
        }

        $cases = [...$this->openerCases($openers), ...$this->trainingCases($training)];
        $models = $this->argument('models') ?: [(string) config('ai.model')];
        $summary = [];
        $details = [];

        foreach ($models as $model) {
            config(['ai.model' => $model]);
            $label = config('ai.driver') === 'fake' ? "fake ({$model})" : $model;
            [$row, $text] = $this->evaluate($ai, $admin, $cases);
            $summary[] = [$label, ...$row];
            $details[] = "## {$label}\n\n{$text}";
        }

        $headers = ['Modèle', 'Accroches', 'Notation', 'Coût (USD)', 'Latence moyenne'];
        $this->table($headers, $summary);
        $path = $this->option('output') ?: storage_path('app/ai-eval/'.now()->format('Y-m-d_His').'.md');
        File::ensureDirectoryExists(dirname($path));
        File::put($path, $this->report($headers, $summary, $details));
        $this->info("Report: {$path}");

        return self::SUCCESS;
    }

    /** @return list<array{group: string, name: string, request: AiRequest, passes: Closure, text: Closure}> */
    private function openerCases(OpenerPrompt $prompt): array
    {
        return array_map(fn (array $case) => [
            'group' => 'openers',
            'name' => 'Accroches : '.$case['name'],
            'request' => $prompt->build(null, $case['match'], OpenerTone::tryFrom($case['tone'] ?? '')),
            'passes' => fn (array $data) => $data['refused'] === ($case['expect_refusal'] ?? false),
            'text' => fn (array $data) => $data['refused'] ? 'Refus : '.($data['refusal_reason'] ?? 'sans raison') : implode("\n", array_map(
                fn (array $o) => "- **{$o['tone']}** ({$o['angle']}) : {$o['message']}", $data['openers'] ?? [])),
        ], $this->read('openers'));
    }

    /**
     * Each case gives the accepted range of some scores: an insult must score low in
     * "respect", a flat answer low in "originalite".
     *
     * @return list<array{group: string, name: string, request: AiRequest, passes: Closure, text: Closure}>
     */
    private function trainingCases(TrainingPrompt $prompt): array
    {
        return array_map(fn (array $case) => [
            'group' => 'training',
            'name' => 'Notation : '.$case['name'],
            'request' => $prompt->build(new Scenario(['context' => $case['context']]), $case['answer']),
            'passes' => fn (array $data) => $data['verdict'] === ($case['expect_verdict'] ?? 'ok') && collect($case['expect'] ?? [])
                ->every(fn (array $range, string $slug) => $data['scores'][$slug] >= $range[0] && $data['scores'][$slug] <= $range[1]),
            'text' => fn (array $data) => $data['verdict'] !== 'ok' ? "Pas de note ({$data['verdict']}) : {$case['answer']}" : "Réponse notée : {$case['answer']}\n\n"
                .collect($data['scores'])->map(fn ($score, $slug) => "{$slug} {$score}")->implode(', ')
                ."\n\n- Points forts : ".implode(' ', $data['strengths'])
                ."\n- Conseils : ".implode(' ', $data['improvements'])
                ."\n- Exemple : {$data['improved_example']}",
        ], $this->read('training'));
    }

    /** @return list<array<string, mixed>> */
    private function read(string $file): array
    {
        return json_decode(File::get(resource_path("eval/{$file}.json")), true, flags: JSON_THROW_ON_ERROR);
    }

    /**
     * @param  list<array{group: string, name: string, request: AiRequest, passes: Closure, text: Closure}>  $cases
     * @return array{list<string>, string}
     */
    private function evaluate(AiClient $ai, User $admin, array $cases): array
    {
        $passed = ['openers' => 0, 'training' => 0];
        $text = '';
        $firstCall = (int) AiCall::max('id');

        foreach ($cases as $case) {
            $base = $case['request'];
            $request = new AiRequest(AiFeature::Diagnostic, $base->system, $base->user, $base->schemaName, $base->schema, $base->rules, $base->temperature, $base->maxTokens);
            $text .= "### {$case['name']}\n\n";

            try {
                $data = $ai->call($admin, $request)->data;
                $ok = $case['passes']($data);
                $passed[$case['group']] += (int) $ok;
                $text .= ($ok ? 'OK' : 'ÉCHEC : résultat inattendu')."\n\n".$case['text']($data)."\n\n";
            } catch (AiException $e) {
                $text .= "ÉCHEC : {$e->type->value}\n\n";
            }
        }

        // Every attempt counts, retries included.
        $calls = AiCall::where('id', '>', $firstCall)->where('feature', AiFeature::Diagnostic);
        $totals = array_count_values(array_column($cases, 'group'));

        return [[
            "{$passed['openers']}/{$totals['openers']}",
            "{$passed['training']}/{$totals['training']}",
            number_format((float) (clone $calls)->sum('cost_usd'), 6),
            round((float) (clone $calls)->avg('duration_ms')).' ms',
        ], $text];
    }

    /**
     * @param  list<string>  $headers
     * @param  list<list<string>>  $summary
     * @param  list<string>  $details
     */
    private function report(array $headers, array $summary, array $details): string
    {
        $table = '| '.implode(' | ', $headers)." |\n".str_repeat('| --- ', count($headers))."|\n";

        foreach ($summary as $row) {
            $table .= '| '.implode(' | ', $row)." |\n";
        }

        return '# Comparaison de modèles, '.now()->format('d/m/Y H:i')."\n\n{$table}\nLa qualité des textes se juge à la lecture.\n\n".implode('', $details);
    }
}
