<?php

namespace App\Console\Commands;

use App\Enums\AiFeature;
use App\Enums\Role;
use App\Models\AiCall;
use App\Models\User;
use App\Services\Ai\AiClient;
use App\Services\Ai\AiException;
use App\Services\Ai\AiRequest;
use App\Services\Opener\OpenerPrompt;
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

    public function handle(AiClient $ai, OpenerPrompt $prompt): int
    {
        $admin = User::where('role', Role::Admin)->first();

        if ($admin === null) {
            $this->error('No administrator account: the calls must be journaled for a user.');

            return self::FAILURE;
        }

        $cases = json_decode(File::get(resource_path('eval/openers.json')), true);
        $models = $this->argument('models') ?: [(string) config('ai.model')];
        $summary = [];
        $details = [];

        foreach ($models as $model) {
            config(['ai.model' => $model]);
            $label = config('ai.driver') === 'fake' ? "fake ({$model})" : $model;
            [$row, $text] = $this->evaluate($ai, $prompt, $admin, $cases);
            $summary[] = [$label, ...$row];
            $details[] = "## {$label}\n\n{$text}";
        }

        $headers = ['Modèle', 'Réussis', 'Coût (USD)', 'Latence moyenne'];
        $this->table($headers, $summary);
        $path = $this->option('output') ?: storage_path('app/ai-eval/'.now()->format('Y-m-d_His').'.md');
        File::ensureDirectoryExists(dirname($path));
        File::put($path, $this->report($headers, $summary, $details));
        $this->info("Report: {$path}");

        return self::SUCCESS;
    }

    /**
     * @param  list<array<string, mixed>>  $cases
     * @return array{array{string, string, string}, string}
     */
    private function evaluate(AiClient $ai, OpenerPrompt $prompt, User $admin, array $cases): array
    {
        $passed = 0;
        $text = '';
        $firstCall = (int) AiCall::max('id');

        foreach ($cases as $case) {
            $base = $prompt->build(null, $case['match']);
            $request = new AiRequest(AiFeature::Diagnostic, $base->system, $base->user, $base->schemaName, $base->schema, $base->rules);
            $text .= "### {$case['name']}\n\n";

            try {
                $data = $ai->call($admin, $request)->data;
                $ok = $data['refused'] === ($case['expect_refusal'] ?? false);
                $passed += (int) $ok;
                $text .= ($ok ? 'OK' : 'ÉCHEC : refus inattendu ou manquant')."\n\n";

                foreach ($data['openers'] ?? [] as $opener) {
                    $text .= "- **{$opener['tone']}** ({$opener['angle']}) : {$opener['message']}\n";
                }
            } catch (AiException $e) {
                $text .= "ÉCHEC : {$e->type->value}\n";
            }

            $text .= "\n";
        }

        // Every attempt counts, retries included.
        $calls = AiCall::where('id', '>', $firstCall)->where('feature', AiFeature::Diagnostic);

        return [[
            "{$passed}/".count($cases),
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
