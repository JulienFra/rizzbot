<?php

namespace Database\Seeders;

use App\Enums\MatchGender;
use App\Models\Scenario;
use App\Models\Skill;
use Illuminate\Database\Seeder;

/**
 * Training scenarios (fictitious people). Keyed by title: re-running updates them.
 * match_gender: woman / man for gendered scenarios, any for gender-neutral ones.
 */
class ScenarioSeeder extends Seeder
{
    public function run(): void
    {
        $skills = Skill::pluck('id', 'slug');

        foreach ($this->scenarios() as [$title, $gender, $difficulty, $skill, $context]) {
            Scenario::updateOrCreate(['title' => $title], [
                'context' => $context,
                'difficulty' => $difficulty,
                'skill_focus_id' => $skills[$skill],
                'match_gender' => $gender,
                'is_active' => true,
            ]);
        }
    }

    /**
     * @return list<array{string, MatchGender, int, string, string}>
     */
    private function scenarios(): array
    {
        $w = MatchGender::Woman;
        $m = MatchGender::Man;
        $a = MatchGender::Any;

        return [
            ['Team ramen', $w, 1, 'personnalisation', "Tu as matché avec Léa, 26 ans. Sa bio : « À la recherche du meilleur ramen de Bruxelles ». Elle t'écrit : « Salut ! Alors, team tonkotsu ou team miso ? » Réponds-lui."],
            ['Le chien sur toutes les photos', $w, 1, 'humour', 'Inès, 24 ans, a un golden retriever sur 4 photos sur 5. Pas de bio. Envoie-lui le premier message.'],
            ['Bio en une phrase', $w, 2, 'originalite', 'Camille, 27 ans, a pour seule bio : « Je juge les gens sur leur playlist ». Envoie-lui le premier message.'],
            ['Elle répond par un mot', $w, 2, 'confiance', 'Tu as écrit à Sarah, 25 ans, une question sur son voyage au Portugal. Elle répond juste : « Cool. » Relance la conversation sans insister lourdement.'],
            ['Le refus poli', $w, 3, 'respect', "Après trois jours d'échanges, tu proposes un verre à Julie, 28 ans. Elle répond : « Je préfère qu'on continue à discuter ici pour l'instant. » Réponds-lui."],
            ['Escalade et café', $w, 2, 'personnalisation', 'Manon, 23 ans, écrit dans sa bio : « Grimpeuse du dimanche, addict au flat white ». Envoie-lui le premier message.'],
            ['Le prompt Hinge', $w, 3, 'humour', 'Sur Hinge, Nora, 29 ans, a répondu au prompt « Mon plus grand talent inutile » par « Je connais toutes les répliques de Shrek 2 ». Réagis à ce prompt.'],
            ['La pro du quiz', $w, 2, 'confiance', "Alice, 26 ans, organise des quiz dans un bar. Elle t'écrit : « Je te préviens, je gagne toujours. » Réponds-lui."],
            ['Le marathonien', $m, 1, 'personnalisation', 'Tu as matché avec Hugo, 27 ans. Sa bio : « Marathon de Berlin en septembre, pizza tous les dimanches ». Envoie-lui le premier message.'],
            ['Il cuisine', $m, 2, 'originalite', "Yanis, 25 ans, a une photo où il sort un pain maison du four. Bio : « Mon levain s'appelle Gérard ». Envoie-lui le premier message."],
            ['Message trop court', $m, 2, 'confiance', "Lucas, 24 ans, t'a envoyé : « hey ». Rien d'autre. Réponds de façon à lancer une vraie conversation."],
            ['Il annule le rendez-vous', $m, 3, 'respect', 'Thomas, 28 ans, devait te voir ce soir. Il écrit : « Désolé, grosse journée, je suis KO. On remet ? » Réponds-lui.'],
            ['Le prompt sur les voyages', $m, 2, 'humour', 'Sur Hinge, Nathan, 26 ans, a répondu au prompt « Ma pire décision en voyage » par « Prendre un bus de nuit de 14 heures pour économiser 12 euros ». Réagis à ce prompt.'],
            ['Le musicien', $m, 1, 'personnalisation', "Adam, 23 ans, joue de la basse dans un groupe. Sa bio : « Si tu aimes les Arctic Monkeys on va s'entendre ». Envoie-lui le premier message."],
            ['Le premier message, sans indice', $a, 1, 'originalite', "Le profil de Sam, 25 ans, n'a que des photos de paysages et aucune bio. Envoie un premier message qui ne soit pas « salut ça va »."],
            ['La conversation qui s’essouffle', $a, 2, 'confiance', 'Vous discutez avec Charlie, 27 ans, depuis une semaine. Les réponses arrivent de plus en plus tard. Écris un message qui relance sans reproche.'],
            ['Le second degré mal compris', $a, 3, 'respect', "Tu as fait une blague sur le métier d'Alex, 26 ans, qui répond : « Hmm, pas sûr que ce soit drôle. » Réponds-lui."],
            ['Proposer un premier rendez-vous', $a, 2, 'confiance', 'Après une bonne conversation sur les expos photo avec Robin, 28 ans, propose un premier rendez-vous concret.'],
            ['Le jeu des deux vérités', $a, 2, 'humour', "Morgan, 24 ans, t'écrit : « Deux vérités et un mensonge : j'ai vécu en Islande, j'ai peur des pigeons, j'ai été figurant dans un film. » Réponds-lui."],
            ['Le compliment qui ne parle pas du physique', $a, 3, 'respect', "Jo, 25 ans, a une bio pleine d'humour sur ses plantes vertes. Fais-lui un compliment sincère, sans parler de son physique."],
        ];
    }
}
