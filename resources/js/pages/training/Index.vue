<script setup lang="ts">
import ExerciseCard from '@/components/ExerciseCard.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Exercise, SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps<{
    scenario: Exercise | null;
    attempts: { id: number; title: string; total: number; played_on: string }[];
    remaining: number;
    demo: boolean;
}>();

const date = (day: string) => new Date(`${day}T12:00:00`).toLocaleDateString('fr-BE');

const { premium } = usePage<SharedData>().props;
</script>

<template>
    <Head title="Rizz du jour" />

    <AppLayout :breadcrumbs="[{ title: 'Rizz du jour', href: '/entrainement' }]">
        <div class="flex w-full max-w-2xl flex-col gap-4 p-4">
            <p class="text-sm">
                Lis la situation et réponds comme dans la vraie vie. Le coach note ta réponse sur 5 compétences et te montre comment faire mieux.
            </p>
            <p v-if="demo" class="rounded-md border border-dashed px-3 py-2 text-sm">
                Mode démonstration : aucune IA n'est branchée, les notes et les conseils sont toujours les mêmes.
            </p>

            <p class="text-sm text-muted-foreground">
                Le coach a choisi cette situation sur ta compétence la plus faible. Pour en travailler une autre :
                <Link v-if="premium" :href="route('improve.index')" class="underline underline-offset-4">S'améliorer</Link>
                <Link v-else :href="route('pricing')" class="underline underline-offset-4">passe Premium</Link>.
            </p>

            <ExerciseCard :scenario="scenario" :remaining="remaining" :action="route('training.store')" draft-name="training" />

            <Card>
                <CardHeader><CardTitle class="text-base">Mes derniers Rizz</CardTitle></CardHeader>
                <CardContent>
                    <p v-if="!attempts.length" class="text-sm text-muted-foreground">Pas encore de Rizz : lance-toi avec celui du jour.</p>
                    <ul class="divide-y">
                        <li v-for="a in attempts" :key="a.id">
                            <Link :href="route('training.show', a.id)" class="flex justify-between gap-3 py-2 text-sm hover:underline">
                                <span
                                    >{{ a.title }} <span class="text-muted-foreground">· {{ date(a.played_on) }}</span></span
                                >
                                <span class="shrink-0 font-medium tabular-nums">{{ a.total }}/100</span>
                            </Link>
                        </li>
                    </ul>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
