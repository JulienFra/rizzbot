<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    displayName: string;
    tier: string | null;
    scenario: string | null;
    quota: { training: number; opener: number };
    summary: { attempts: number; streak: number; best: number | null; average: number | null; level: string | null };
    weakest: string | null;
}>();
</script>

<template>
    <Head title="Accueil" />

    <AppLayout :breadcrumbs="[{ title: 'Accueil', href: '/dashboard' }]">
        <div class="flex w-full max-w-5xl flex-col gap-4 p-4">
            <div>
                <h1 class="text-2xl font-semibold">Salut {{ displayName }}</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    <template v-if="summary.streak">{{ summary.streak }} jour{{ summary.streak > 1 ? 's' : '' }} de suite. </template>
                    <template v-if="quota.training > 0">Ton Rizz du jour t'attend.</template>
                    <template v-else>Rizz du jour terminé. Reviens demain.</template>
                </p>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <Card>
                    <CardHeader><CardTitle class="text-base">Rizz du jour</CardTitle></CardHeader>
                    <CardContent class="flex flex-col items-start gap-3 text-sm">
                        <p v-if="quota.training > 0 && scenario">Situation : {{ scenario }}. Il te reste {{ quota.training }} Rizz aujourd'hui.</p>
                        <p v-else>Relis tes derniers conseils en attendant le prochain exercice.</p>
                        <Button as-child :variant="quota.training > 0 ? 'default' : 'outline'">
                            <Link :href="route('training.index')">{{ quota.training > 0 ? "S'entraîner" : 'Voir mes Rizz' }}</Link>
                        </Button>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader><CardTitle class="text-base">Opener</CardTitle></CardHeader>
                    <CardContent class="flex flex-col items-start gap-3 text-sm">
                        <p>
                            Un nouveau match ? Trouve ton premier message. Il te reste {{ quota.opener }} génération{{
                                quota.opener > 1 ? 's' : ''
                            }}
                            aujourd'hui.
                        </p>
                        <Button as-child variant="outline"><Link :href="route('openers.index')">Préparer un message</Link></Button>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader><CardTitle class="text-base">Mon évolution</CardTitle></CardHeader>
                    <CardContent class="flex flex-col items-start gap-3 text-sm">
                        <p v-if="summary.level">
                            Niveau {{ summary.level }}, meilleure note {{ summary.best }}/100.
                            <template v-if="weakest">À travailler : {{ weakest }}.</template>
                        </p>
                        <p v-else>Joue ton premier Rizz pour connaître ton niveau.</p>
                        <Button as-child variant="outline"><Link :href="route('progress')">Voir mes courbes</Link></Button>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader
                        ><CardTitle class="text-base">Mon compte {{ tier }}</CardTitle></CardHeader
                    >
                    <CardContent class="flex flex-col items-start gap-3 text-sm">
                        <p>Tes centres d'intérêt et ton style d'humour guident les accroches de l'Opener.</p>
                        <Button as-child variant="outline"><Link :href="route('onboarding.edit')">Modifier mon profil</Link></Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
