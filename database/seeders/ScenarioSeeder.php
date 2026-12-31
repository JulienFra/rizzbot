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

            // Second batch: at least 7 exercises per skill for every preference.
            ['Elle demande ce que tu fais', $w, 1, 'confiance', "Clara, 25 ans, t'écrit : « Et toi, tu fais quoi dans la vie ? » Réponds sans réciter ton CV, et donne-lui envie de continuer."],
            ["Choisis l'endroit", $w, 3, 'confiance', "Tu discutes avec Lina, 27 ans, de vos plats préférés. Elle écrit : « Ok pour un resto, mais c'est toi qui choisis. » Réponds-lui avec une vraie proposition."],
            ['Il lance un défi', $m, 1, 'confiance', 'Mehdi, 26 ans, écrit dans sa bio : « Imbattable à Mario Kart ». Tu joues aussi. Envoie-lui le premier message.'],
            ['Il hésite entre deux soirs', $m, 2, 'confiance', 'Tu as proposé un café à Antoine, 28 ans. Il répond : « Oui avec plaisir ! Jeudi ou samedi, je sais pas trop. » Réponds-lui pour fixer le rendez-vous.'],
            ['La question piège', $m, 3, 'confiance', "Karim, 29 ans, t'écrit : « Pourquoi je devrais répondre à toi plutôt qu'aux autres ? » Réponds avec assurance, sans te vanter."],
            ['Vous avez un point commun', $a, 1, 'confiance', "Lou, 24 ans, écrit dans sa bio : « Toujours d'accord pour un karaoké raté ». Tu adores ça aussi. Envoie-lui le premier message."],
            ['Passer des messages à un appel', $a, 3, 'confiance', 'Tu échanges avec Sacha, 27 ans, depuis dix jours. Propose un court appel, en lui laissant la liberté de dire non.'],
            ['La plante qui survit', $w, 1, 'humour', "Zoé, 24 ans, écrit dans sa bio : « J'ai gardé un cactus en vie pendant un an, je suis prête pour l'engagement ». Envoie-lui le premier message."],
            ['Le chat qui dirige tout', $w, 2, 'humour', 'Élise, 28 ans, a pour bio : « Mon chat valide tous mes rendez-vous ». Envoie-lui le premier message.'],
            ['La blague ratée', $w, 3, 'humour', 'Tu as envoyé un jeu de mots à Yasmine, 26 ans. Elle répond : « Aïe. Elle était vraiment nulle celle-là. » Rebondis avec autodérision.'],
            ['Le roi du barbecue', $m, 1, 'humour', 'Maxime, 27 ans, pose avec un tablier « Chef de rien du tout » devant un barbecue en feu. Envoie-lui le premier message.'],
            ['Il a peur des oies', $m, 2, 'humour', 'Sur Hinge, Romain, 25 ans, a répondu au prompt « Ma peur irrationnelle » par « Les oies. Elles savent. » Réagis à ce prompt.'],
            ['Le débat du siècle', $m, 3, 'humour', "Bilal, 26 ans, t'écrit : « Question éliminatoire : tu mets le lait avant ou après les céréales ? » Réponds-lui."],
            ['La photo en costume de dinosaure', $a, 1, 'humour', 'Noa, 23 ans, porte un costume de dinosaure sur sa première photo. Aucune explication. Envoie-lui le premier message.'],
            ['Le message vocal de six minutes', $a, 3, 'humour', "Eden, 26 ans, t'écrit : « Pardon d'avance, je t'ai fait un vocal de six minutes sur ma journée. » Réponds avec humour, sans te moquer méchamment."],
            ['Elle aime voyager', $w, 1, 'originalite', "Chloé, 25 ans, écrit seulement : « J'aime voyager, lire et rire ». Comme beaucoup de monde. Envoie-lui un premier message qui sort du lot."],
            ['La collection étrange', $w, 2, 'originalite', "Agathe, 27 ans, collectionne les magnets de villes où elle n'est jamais allée. Envoie-lui le premier message."],
            ['Déjà cent messages', $w, 3, 'originalite', 'Anaïs, 29 ans, écrit dans sa bio : « Si ton message commence par “Hello, ça va ?”, je dors déjà ». Envoie-lui le premier message.'],
            ['Le fan de vinyles', $m, 1, 'originalite', 'Théo, 26 ans, pose devant un mur de vinyles. Sa bio : « Face A ou face B ? » Envoie-lui le premier message.'],
            ["Le prof d'histoire", $m, 2, 'originalite', "Julien, 29 ans, enseigne l'histoire. Sa bio : « Je peux rendre la guerre de Cent Ans passionnante ». Envoie-lui le premier message."],
            ['Rien que des photos de vélo', $m, 2, 'originalite', 'Simon, 28 ans, a six photos de son vélo et une seule de lui. Pas de bio. Envoie-lui le premier message.'],
            ['La question du dimanche soir', $m, 3, 'originalite', 'Tu parles avec Rayan, 25 ans, depuis deux jours, toujours de travail. Pose-lui une question qui change vraiment de sujet.'],
            ['Trois émojis pour toute bio', $a, 2, 'originalite', "La bio d'Andréa, 24 ans, se limite à trois émojis : une vague, une pizza et une fusée. Envoie-lui le premier message."],
            ['Reprendre après un mois', $a, 3, 'originalite', "Tu n'as plus parlé avec Yaël, 27 ans, depuis un mois, sans raison particulière. Reprends contact autrement que par « Tu deviens quoi ? »."],
            ['La pâtissière du dimanche', $w, 1, 'personnalisation', "Pauline, 26 ans, écrit dans sa bio : « Je rate mes macarons depuis 2021, mais j'y crois ». Envoie-lui le premier message."],
            ['Elle apprend le japonais', $w, 2, 'personnalisation', "Maya, 24 ans, écrit : « J'apprends le japonais pour lire des mangas sans attendre la traduction ». Envoie-lui le premier message."],
            ['Le détail oublié', $w, 3, 'personnalisation', "Hier, Salomé, 28 ans, t'a dit qu'elle passait un entretien ce matin pour un poste dans un musée. Écris-lui aujourd'hui."],
            ['Le randonneur', $m, 1, 'personnalisation', "Quentin, 27 ans, écrit dans sa bio : « Objectif : dormir dans dix refuges avant mes 30 ans. J'en suis à six ». Envoie-lui le premier message."],
            ['Le bénévole', $m, 2, 'personnalisation', 'Samir, 25 ans, est bénévole dans un refuge pour animaux le samedi. Sa bio : « Je repars toujours avec des poils partout ». Envoie-lui le premier message.'],
            ["Deux passions qui n'ont rien à voir", $m, 3, 'personnalisation', 'Arthur, 29 ans, fait du rugby et du tricot. Il dit que les deux demandent de la patience. Envoie-lui le premier message.'],
            ['Le cinéma en plein air', $a, 1, 'personnalisation', 'Alix, 25 ans, écrit : « Je préfère un vieux film en plein air à une soirée en boîte ». Envoie-lui le premier message.'],
            ['La playlist partagée', $a, 2, 'personnalisation', "Swan, 26 ans, t'envoie une chanson en disant : « Celle-là, je l'écoute quand j'ai besoin de courage. » Réponds-lui."],
            ['Elle préfère prendre son temps', $w, 1, 'respect', "Emma, 24 ans, écrit dans sa bio : « Je réponds lentement, ce n'est pas contre toi ». Envoie-lui un premier message qui en tient compte."],
            ['Elle a eu une mauvaise journée', $w, 2, 'respect', "Louise, 27 ans, t'écrit : « Journée horrible, je ne suis pas de bonne compagnie ce soir. » Réponds-lui."],
            ['Elle ne veut pas donner son numéro', $w, 3, 'respect', 'Tu as demandé son numéro à Nina, 25 ans. Elle répond : « Je ne le donne jamais avant une première rencontre. » Réponds-lui.'],
            ["Il ne boit pas d'alcool", $m, 1, 'respect', 'Tu as proposé une bière à Ismaël, 26 ans. Il répond : « Je ne bois pas, mais merci ! » Réponds-lui avec une autre idée.'],
            ["Il sort d'une rupture", $m, 2, 'respect', "Florian, 28 ans, te dit : « Je sors d'une longue relation, je préfère y aller doucement. » Réponds-lui."],
            ["Il n'est pas intéressé", $m, 3, 'respect', 'Après quelques messages, Bastien, 27 ans, écrit : « Tu es sympa, mais je ne sens pas le truc entre nous. » Réponds-lui.'],
            ['Tu as oublié de répondre', $a, 2, 'respect', "Tu as laissé le message d'Ari, 25 ans, sans réponse pendant une semaine. Réponds enfin, sans inventer d'excuse."],
            ['Un sujet trop personnel', $a, 3, 'respect', 'Tu as posé une question sur sa famille à Loïs, 26 ans, qui répond : « Je préfère ne pas en parler. » Réponds-lui.'],
        ];
    }
}
