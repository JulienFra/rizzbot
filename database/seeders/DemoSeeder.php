<?php

namespace Database\Seeders;

use App\Enums\AiErrorType;
use App\Enums\AiFeature;
use App\Enums\Goal;
use App\Enums\HumorStyle;
use App\Enums\LookingFor;
use App\Enums\OpenerStatus;
use App\Enums\OpenerTone;
use App\Enums\Platform;
use App\Enums\Role;
use App\Models\AiCall;
use App\Models\MatchProfile;
use App\Models\Scenario;
use App\Models\Skill;
use App\Models\Tier;
use App\Models\User;
use App\Services\Training\ScoreCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

/**
 * Demo accounts and history (spec §4.4), for the review and local development.
 * The password comes from DEMO_PASSWORD; in production the seeder refuses to run without it.
 */
class DemoSeeder extends Seeder
{
    public const ACCOUNTS = [
        'admin' => 'admin@rizzbot.test',
        'free' => 'free@rizzbot.test',
        'premium' => 'premium@rizzbot.test',
    ];

    public function run(ScoreCalculator $calculator): void
    {
        $password = config('app.demo_password');
        if (blank($password)) {
            if (app()->isProduction()) {
                $this->command?->error('DEMO_PASSWORD is empty: demo accounts not created in production.');

                return;
            }
            $password = 'password';
        }

        if (User::where('email', self::ACCOUNTS['premium'])->exists()) {
            $this->command?->info('Demo accounts already exist: skipped.');

            return;
        }

        fake()->seed(2026);
        $free = Tier::firstWhere('slug', Tier::FREE);
        $premium = Tier::firstWhere('slug', Tier::PREMIUM);
        $hash = Hash::make($password);

        $admin = $this->account('rizz_admin', self::ACCOUNTS['admin'], $hash, $premium, Role::Admin, 'Julien', LookingFor::Everyone);
        $freeUser = $this->account('free_demo', self::ACCOUNTS['free'], $hash, $free, Role::User, 'Sam', LookingFor::Men);
        $premiumUser = $this->account('premium_demo', self::ACCOUNTS['premium'], $hash, $premium, Role::User, 'Max', LookingFor::Women);

        $this->trainingHistory($premiumUser, 30, $calculator);
        $this->trainingHistory($freeUser, 6, $calculator);
        $this->matchesAndOpeners($premiumUser, 3);
        $this->matchesAndOpeners($freeUser, 1);
        $this->failedCalls([$premiumUser, $freeUser, $admin]);
    }

    private function account(string $name, string $email, string $hash, Tier $tier, Role $role, string $displayName, LookingFor $lookingFor): User
    {
        $user = User::forceCreate([
            'name' => $name,
            'email' => $email,
            'password' => $hash,
            'email_verified_at' => now(),
            'age_confirmed_at' => now(),
            'role' => $role,
            'tier_id' => $tier->id,
        ]);

        $user->datingProfile()->create([
            'display_name' => $displayName,
            'age' => fake()->numberBetween(21, 29),
            'looking_for' => $lookingFor,
            'looking_for_consent_at' => now(),
            'interests' => fake()->randomElements(['escalade', 'cuisine', 'cinéma', 'jeux vidéo', 'voyages', 'musique', 'lecture', 'running'], 4),
            'humor_style' => fake()->randomElement(HumorStyle::cases()),
            'bio' => 'Compte de démonstration.',
            'goal' => fake()->randomElement(Goal::cases()),
        ]);

        return $user;
    }

    /**
     * One attempt a day for the last $days days (not today, so the demo can play),
     * slowly improving, with "personnalisation" as the weakest skill.
     */
    private function trainingHistory(User $user, int $days, ScoreCalculator $calculator): void
    {
        $skills = Skill::pluck('id', 'slug');
        $weights = $calculator->weights();
        $scenarios = Scenario::active()
            ->forLookingFor($user->datingProfile->looking_for)
            ->pluck('id')
            ->all();

        for ($i = $days; $i >= 1; $i--) {
            $day = today()->subDays($i);
            $progress = ($days - $i) / max(1, $days - 1);
            $scores = [];
            foreach (Skill::SLUGS as $slug) {
                $base = $slug === 'personnalisation' ? 3 : 5;
                $scores[$slug] = max(0, min(10, (int) round($base + 3 * $progress + fake()->numberBetween(-1, 1))));
            }

            $call = $this->logCall($user, AiFeature::Training, $day->copy()->setTime(fake()->numberBetween(8, 22), fake()->numberBetween(0, 59)));

            $attempt = $user->trainingAttempts()->forceCreate([
                'user_id' => $user->id,
                'scenario_id' => $scenarios[$i % count($scenarios)],
                'answer' => 'Réponse de démonstration n°'.($days - $i + 1).'.',
                'total_score' => $calculator->total($scores, $weights),
                'strengths' => ['Tu rebondis sur un détail du profil.'],
                'improvements' => ['Termine par une question ouverte.'],
                'improved_example' => 'Exemple amélioré de démonstration.',
                'ai_call_id' => $call->id,
                'played_on' => $day->toDateString(),
                'created_at' => $call->created_at,
                'updated_at' => $call->created_at,
            ]);

            foreach ($scores as $slug => $score) {
                $attempt->scores()->forceCreate(['training_attempt_id' => $attempt->id, 'skill_id' => $skills[$slug], 'score' => $score]);
            }
        }
    }

    private function matchesAndOpeners(User $user, int $count): void
    {
        $statuses = [OpenerStatus::Replied, OpenerStatus::Sent, OpenerStatus::NoReply, OpenerStatus::Proposed];

        for ($i = 0; $i < $count; $i++) {
            $created = now()->subDays(fake()->numberBetween(1, 12));
            $match = MatchProfile::forceCreate([
                'user_id' => $user->id,
                'nickname' => fake()->firstName(),
                'platform' => fake()->randomElement(Platform::cases()),
                'bio' => 'Profil fictif de démonstration.',
                'interests' => fake()->randomElements(['randonnée', 'jazz', 'pâtisserie', 'séries', 'yoga', 'photo', 'brunch'], 3),
                'prompts' => 'Mon dimanche idéal : marché, brunch et sieste.',
                'expires_at' => $created->copy()->addDays(MatchProfile::RETENTION_DAYS),
                'created_at' => $created,
                'updated_at' => $created,
            ]);

            $call = $this->logCall($user, AiFeature::Opener, $created);
            foreach (OpenerTone::cases() as $n => $tone) {
                if ($n === 3) {
                    break;
                }
                $match->openers()->forceCreate([
                    'match_profile_id' => $match->id,
                    'message' => "Accroche de démonstration ({$tone->label()}).",
                    'tone' => $tone,
                    'angle' => 'Ses centres d’intérêt',
                    'status' => $statuses[($i + $n) % count($statuses)],
                    'ai_call_id' => $call->id,
                ]);
            }
        }
    }

    /**
     * A few failures of each type over the last 14 days, for the admin dashboard.
     *
     * @param  list<User>  $users
     */
    private function failedCalls(array $users): void
    {
        foreach (AiErrorType::cases() as $n => $type) {
            AiCall::factory()->failed($type)->create([
                'user_id' => $users[$n % count($users)]->id,
                'feature' => $n % 2 ? AiFeature::Opener : AiFeature::Training,
                'created_at' => now()->subDays(fake()->numberBetween(0, 13)),
            ]);
        }
    }

    private function logCall(User $user, AiFeature $feature, Carbon $at): AiCall
    {
        return AiCall::factory()->create([
            'user_id' => $user->id,
            'feature' => $feature,
            'created_at' => $at,
        ]);
    }
}
