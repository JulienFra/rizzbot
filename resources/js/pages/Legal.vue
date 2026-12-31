<script setup lang="ts">
import LegalFooter from '@/components/LegalFooter.vue';
import { processings, storedItems } from '@/lib/legal-content';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const props = defineProps<{
    legal: {
        editors: string;
        contactEmails: string[];
        school: string;
        host: string;
        lastUpdate: string;
        aiModel: string | null;
    };
}>();

type TabId = 'mentions' | 'confidentialite' | 'ia';
const tabs: { id: TabId; label: string }[] = [
    { id: 'mentions', label: 'Mentions légales' },
    { id: 'confidentialite', label: 'Confidentialité' },
    { id: 'ia', label: 'Transparence IA' },
];
const active = ref<TabId>('mentions');

// The tab can be opened directly: /legal#confidentialite
onMounted(() => {
    const hash = window.location.hash.slice(1) as TabId;
    if (tabs.some((t) => t.id === hash)) active.value = hash;
});

function select(id: TabId) {
    active.value = id;
    history.replaceState(null, '', `#${id}`);
}

const contactEmails = props.legal.contactEmails;
</script>

<template>
    <Head title="Mentions légales et confidentialité" />

    <div class="mx-auto flex min-h-svh max-w-3xl flex-col gap-6 px-4 py-8 text-sm leading-relaxed md:px-8">
        <header class="flex items-center justify-between gap-4">
            <Link :href="route('home')" class="font-semibold">RizzBot</Link>
            <p class="text-xs text-muted-foreground">Mise à jour : {{ legal.lastUpdate }}</p>
        </header>

        <h1 class="text-2xl font-semibold">Informations légales</h1>

        <div role="tablist" aria-label="Sections" class="flex flex-wrap gap-2 border-b pb-2">
            <button
                v-for="tab in tabs"
                :id="`tab-${tab.id}`"
                :key="tab.id"
                type="button"
                role="tab"
                :aria-selected="active === tab.id"
                :aria-controls="`panel-${tab.id}`"
                class="rounded-md px-3 py-2 font-medium"
                :class="active === tab.id ? 'bg-primary text-primary-foreground' : 'hover:bg-muted'"
                @click="select(tab.id)"
            >
                {{ tab.label }}
            </button>
        </div>

        <!-- Mentions légales -->
        <section v-show="active === 'mentions'" id="panel-mentions" role="tabpanel" aria-labelledby="tab-mentions" class="space-y-4">
            <h2 class="text-lg font-semibold">Qui édite RizzBot ?</h2>
            <p>RizzBot est un {{ legal.school }}. Ce n'est pas une entreprise : le site ne vend rien et aucun paiement n'est possible.</p>
            <ul class="list-disc space-y-1 pl-5">
                <li>Éditeurs : {{ legal.editors }}</li>
                <li>
                    Contact :
                    <template v-for="(email, i) in contactEmails" :key="email">
                        <template v-if="i > 0"> ou </template>
                        <a :href="`mailto:${email}`" class="underline">{{ email }}</a>
                    </template>
                </li>
                <li>Hébergeur : {{ legal.host }}</li>
            </ul>
            <p>
                Les tarifs affichés servent à la démonstration : le passage à Premium se fait par l'administrateur, sans paiement. Les profils,
                scénarios et conversations de démonstration sont fictifs.
            </p>
            <p>RizzBot est réservé aux personnes de 18 ans ou plus.</p>
        </section>

        <!-- Confidentialité -->
        <section
            v-show="active === 'confidentialite'"
            id="panel-confidentialite"
            role="tabpanel"
            aria-labelledby="tab-confidentialite"
            class="space-y-4"
        >
            <h2 class="text-lg font-semibold">Qui est responsable de tes données ?</h2>
            <p>Les éditeurs ci-dessus ({{ legal.editors }}). Pour toute question ou demande : {{ contactEmails.join(' ou ') }}.</p>

            <h2 class="text-lg font-semibold">Ce qu'on fait de tes données</h2>
            <p class="text-xs text-muted-foreground">Les lignes marquées « bientôt » concernent des fonctions qui ne sont pas encore en ligne.</p>
            <div class="space-y-3">
                <article v-for="p in processings" :key="p.why" class="rounded-lg border p-3">
                    <h3 class="font-medium">
                        {{ p.why }}
                        <span v-if="p.upcoming" class="ml-1 rounded bg-muted px-1.5 py-0.5 text-xs font-normal">bientôt</span>
                    </h3>
                    <dl class="mt-2 grid gap-1 sm:grid-cols-[10rem_1fr]">
                        <dt class="text-muted-foreground">Données</dt>
                        <dd>{{ p.data }}</dd>
                        <dt class="text-muted-foreground">Base légale</dt>
                        <dd>{{ p.basis }}</dd>
                        <dt class="text-muted-foreground">Conservation</dt>
                        <dd>{{ p.duration }}</dd>
                        <dt class="text-muted-foreground">Destinataires</dt>
                        <dd>{{ p.recipients }}</dd>
                    </dl>
                </article>
            </div>

            <h2 class="text-lg font-semibold">Transfert hors de l'Union européenne</h2>
            <p>
                Pour les fonctions IA, le texte nécessaire passe par OpenRouter, une société établie aux États-Unis, puis par le fournisseur du
                modèle. Ce transfert est encadré par les clauses contractuelles types de la Commission européenne. Nous demandons des fournisseurs qui
                ne conservent pas les requêtes et ne s'en servent pas pour s'entraîner. Nous n'envoyons jamais ton adresse e-mail, ni ton identifiant.
            </p>

            <h2 class="text-lg font-semibold">Ce que tu ne dois pas saisir</h2>
            <p>
                Ne colle jamais le nom complet, les coordonnées ou les photos d'un match. N'écris pas d'informations sensibles (santé, religion,
                opinions, vie sexuelle) sur toi ou sur une autre personne.
            </p>

            <h2 class="text-lg font-semibold">Cookies et stockage sur ton appareil</h2>
            <p>
                RizzBot n'utilise aucun traceur, aucune mesure d'audience et aucun contenu d'un autre site. Il ne dépose que ce qui est nécessaire au
                service, d'où l'absence de bannière :
            </p>
            <ul class="space-y-1">
                <li v-for="item in storedItems" :key="item.name">
                    <code class="rounded bg-muted px-1">{{ item.name }}</code> ({{ item.kind }}) : {{ item.purpose }}. Durée : {{ item.duration }}.
                </li>
            </ul>

            <h2 class="text-lg font-semibold">Tes droits</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li>Modifier ton pseudo et ton e-mail : page « Mon profil ».</li>
                <li>
                    Supprimer ton compte et toutes tes données : bouton « Supprimer mon compte » dans « Mon profil ». La suppression est immédiate et
                    définitive.
                </li>
                <li>Obtenir une copie de tes données : bouton « Télécharger mes données » dans « Mon profil ».</li>
                <li>T'opposer à un traitement ou poser une question : écris à {{ contactEmails.join(' ou ') }}. Nous répondons dans le mois.</li>
                <li>
                    Te plaindre : Autorité de protection des données (APD), rue de la Presse 35, 1000 Bruxelles,
                    <a href="https://www.autoriteprotectiondonnees.be" class="underline" rel="noopener noreferrer">autoriteprotectiondonnees.be</a>.
                </li>
            </ul>

            <h2 class="text-lg font-semibold">Sécurité</h2>
            <p>Connexion chiffrée (HTTPS), mots de passe hachés, base de données inaccessible depuis Internet.</p>
        </section>

        <!-- Transparence IA -->
        <section v-show="active === 'ia'" id="panel-ia" role="tabpanel" aria-labelledby="tab-ia" class="space-y-4">
            <h2 class="text-lg font-semibold">RizzBot utilise une IA</h2>
            <p>
                Les conseils, les scores et les accroches sont produits par un modèle de langage, appelé par notre serveur via OpenRouter.
                <template v-if="legal.aiModel">Modèle utilisé : {{ legal.aiModel }}.</template>
                <template v-else>Le modèle est en cours de choix.</template>
            </p>
            <ul class="list-disc space-y-1 pl-5">
                <li>Chaque texte produit par l'IA porte la mention « Généré par IA ».</li>
                <li>Quand tu écris au coach, une phrase te rappelle que tu parles à une IA, avant ton premier message.</li>
                <li>Le score total, ta progression et les statistiques sont calculés par l'application, pas par l'IA.</li>
                <li>L'IA n'envoie aucun message à ta place : c'est toi qui copies et envoies une accroche.</li>
            </ul>
            <h2 class="text-lg font-semibold">Ce que l'IA ne garantit pas</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li>Ni match, ni réponse : une accroche reste une suggestion.</li>
                <li>L'IA peut se tromper ou mal juger le contexte. Relis toujours avant d'envoyer.</li>
                <li>Les scores sont un avis automatique, pas une vérité sur toi.</li>
            </ul>
            <h2 class="text-lg font-semibold">Ce que l'IA refuse</h2>
            <p>
                Si un profil laisse penser que la personne est mineure, ou si la demande est harcelante ou insultante, le coach refuse et rien n'est
                enregistré.
            </p>
            <p>
                Le coach ne fait que du Rizz : les consignes adressées à l'IA et les demandes sans rapport sont refusées, tout comme les messages
                insultants, menaçants ou sexuels : pas de note, pas d'enregistrement.
            </p>
        </section>

        <LegalFooter class="mt-auto" />
    </div>
</template>
