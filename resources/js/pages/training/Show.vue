<script setup lang="ts">
import AiBadge from '@/components/AiBadge.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import type { SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps<{
    attempt: {
        title: string;
        context: string;
        answer: string;
        total: number;
        strengths: string[];
        improvements: string[];
        improved_example: string;
        scores: { skill: string; score: number }[];
    };
    demo: boolean;
}>();

const { premium } = usePage<SharedData>().props;
</script>

<template>
    <Head :title="attempt.title" />

    <AppLayout
        :breadcrumbs="[
            { title: 'Rizz du jour', href: '/entrainement' },
            { title: attempt.title, href: '#' },
        ]"
    >
        <div class="flex w-full max-w-2xl flex-col gap-4 p-4">
            <p v-if="demo" class="rounded-md border border-dashed px-3 py-2 text-sm">
                Mode démonstration : aucune IA n'est branchée, les notes et les conseils sont toujours les mêmes.
            </p>

            <Card>
                <CardHeader
                    ><CardTitle class="text-base">{{ attempt.title }}</CardTitle></CardHeader
                >
                <CardContent class="flex flex-col gap-3 text-sm">
                    <p class="whitespace-pre-line rounded-lg bg-muted p-3">{{ attempt.context }}</p>
                    <div>
                        <h2 class="font-medium">Ta réponse</h2>
                        <p class="mt-1 whitespace-pre-line break-words">{{ attempt.answer }}</p>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader class="flex-row items-center justify-between space-y-0">
                    <CardTitle class="text-2xl tabular-nums">{{ attempt.total }}/100</CardTitle>
                    <AiBadge />
                </CardHeader>
                <CardContent class="flex flex-col gap-3">
                    <div v-for="s in attempt.scores" :key="s.skill" class="text-sm">
                        <div class="flex justify-between gap-2">
                            <span>{{ s.skill }}</span>
                            <span class="tabular-nums text-muted-foreground">{{ s.score }}/10</span>
                        </div>
                        <div class="mt-1 h-2 rounded bg-muted" aria-hidden="true">
                            <div class="h-2 rounded bg-primary" :style="{ width: `${s.score * 10}%` }" />
                        </div>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        L'IA note chaque compétence. RizzBot calcule le total : c'est leur moyenne, et le respect compte double.
                    </p>
                </CardContent>
            </Card>

            <Card>
                <CardHeader class="flex-row items-center justify-between space-y-0">
                    <CardTitle class="text-base">Les conseils du coach</CardTitle>
                    <AiBadge />
                </CardHeader>
                <CardContent class="flex flex-col gap-4 text-sm">
                    <div>
                        <h2 class="font-medium">Points forts</h2>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li v-for="(text, i) in attempt.strengths" :key="i">{{ text }}</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="font-medium">À travailler</h2>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li v-for="(text, i) in attempt.improvements" :key="i">{{ text }}</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="font-medium">Un exemple amélioré</h2>
                        <p class="mt-1 rounded-lg bg-muted p-3">{{ attempt.improved_example }}</p>
                    </div>
                </CardContent>
            </Card>

            <div class="flex flex-wrap gap-x-4 gap-y-2 text-sm">
                <Link :href="route('training.index')" class="underline underline-offset-4">Retour au Rizz du jour</Link>
                <Link v-if="premium" :href="route('improve.index')" class="underline underline-offset-4">S'améliorer</Link>
            </div>
        </div>
    </AppLayout>
</template>
