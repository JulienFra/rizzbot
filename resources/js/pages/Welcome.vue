<script setup lang="ts">
import LandingDemo from '@/components/LandingDemo.vue';
import PricingTable from '@/components/PricingTable.vue';
import { Button } from '@/components/ui/button';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { SharedData, TierOffer } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps<{ tiers: TierOffer[] }>();

const user = usePage<SharedData>().props.auth.user;

const benefits = [
    { title: 'Tu progresses un peu chaque jour', text: 'Une situation, ta réponse, une note sur 5 compétences et un exemple pour faire mieux.' },
    {
        title: 'Tu ne bloques plus au premier message',
        text: 'Décris le profil de ton match : tu reçois 3 idées qui partent de ses centres d’intérêt.',
    },
    { title: 'Tu vois ce qui change', text: 'Tes courbes montrent où tu t’améliores et quelle compétence travailler ensuite.' },
];

const questions = [
    {
        q: 'Est-ce que RizzBot me garantit des matchs ?',
        a: 'Non. Ni match, ni réponse. RizzBot t’aide à écrire de meilleurs messages, le reste dépend de vous deux.',
    },
    {
        q: 'Est-ce une vraie personne qui me conseille ?',
        a: 'Non, c’est une intelligence artificielle. Ses notes et ses conseils peuvent se tromper : garde ton propre jugement.',
    },
    {
        q: 'Est-ce que RizzBot envoie des messages à ma place ?',
        a: 'Jamais. Tu copies le message qui te plaît, tu le modifies et tu l’envoies toi-même.',
    },
    {
        q: 'Que deviennent mes données ?',
        a: 'Les profils de tes matchs sont effacés après 30 jours. Tu peux supprimer ton compte et toutes ses données quand tu veux.',
    },
    { q: 'Est-ce que je dois payer ?', a: 'Non. RizzBot est un projet d’école : aucun paiement n’est possible sur ce site.' },
];
</script>

<template>
    <Head title="Entraîne-toi à écrire des messages qui donnent envie de répondre" />

    <PublicLayout>
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-16 px-4 py-10 md:py-16">
            <section class="max-w-2xl">
                <h1 class="text-4xl font-semibold tracking-tight md:text-5xl">« Salut ça va » ne marche plus. Entraîne-toi.</h1>
                <p class="mt-4 text-lg text-muted-foreground">
                    RizzBot est un coach de messages pour les applications de rencontre. Une intelligence artificielle note tes réponses et t'aide à
                    écrire le premier message.
                </p>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <Button as-child size="lg">
                        <Link :href="user ? route('dashboard') : route('register')">{{
                            user ? 'Aller à mon espace' : 'Commencer gratuitement'
                        }}</Link>
                    </Button>
                    <span class="text-sm text-muted-foreground">Réservé aux 18 ans ou plus</span>
                </div>
            </section>

            <section aria-labelledby="demo">
                <h2 id="demo" class="mb-4 text-2xl font-semibold tracking-tight">Comment ça marche</h2>
                <LandingDemo />
            </section>

            <section class="grid gap-8 md:grid-cols-3">
                <div v-for="b in benefits" :key="b.title">
                    <h2 class="font-semibold">{{ b.title }}</h2>
                    <p class="mt-2 text-sm text-muted-foreground">{{ b.text }}</p>
                </div>
            </section>

            <section aria-labelledby="tarifs">
                <h2 id="tarifs" class="mb-4 text-2xl font-semibold tracking-tight">Tarifs</h2>
                <PricingTable :tiers="tiers" />
            </section>

            <section aria-labelledby="faq" class="max-w-3xl">
                <h2 id="faq" class="mb-4 text-2xl font-semibold tracking-tight">Questions fréquentes</h2>
                <div class="divide-y border-y">
                    <details v-for="item in questions" :key="item.q" class="py-3">
                        <summary class="cursor-pointer font-medium">{{ item.q }}</summary>
                        <p class="mt-2 text-sm text-muted-foreground">{{ item.a }}</p>
                    </details>
                </div>
            </section>
        </div>
    </PublicLayout>
</template>
