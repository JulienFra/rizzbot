<script setup lang="ts">
import ExerciseCard from '@/components/ExerciseCard.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Exercise } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    scenario: Exercise | null;
    skills: { slug: string; name: string; average: number | null }[];
    chosenSkill: string;
    remaining: number;
    demo: boolean;
}>();
</script>

<template>
    <Head title="S'améliorer" />

    <AppLayout :breadcrumbs="[{ title: 'S\'améliorer', href: '/ameliorer' }]">
        <div class="flex w-full max-w-2xl flex-col gap-4 p-4">
            <p class="text-sm">
                Choisis la compétence à travailler. Cet exercice compte dans tes Rizz de la journée, mais ne change pas ton Rizz du jour.
            </p>
            <p v-if="demo" class="rounded-md border border-dashed px-3 py-2 text-sm">
                Mode démonstration : aucune IA n'est branchée, les notes et les conseils sont toujours les mêmes.
            </p>

            <nav aria-label="Compétence à travailler">
                <ul class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                    <li v-for="s in skills" :key="s.slug">
                        <Link
                            :href="route('improve.index', { skill: s.slug })"
                            :aria-current="s.slug === chosenSkill ? 'true' : undefined"
                            preserve-state
                            preserve-scroll
                            replace
                            class="flex flex-col rounded-md border px-3 py-2 text-sm"
                            :class="s.slug === chosenSkill ? 'border-primary font-semibold' : 'hover:bg-muted'"
                        >
                            {{ s.name }}
                            <span class="text-xs font-normal text-muted-foreground">{{
                                s.average === null ? 'Pas encore noté' : `${s.average.toLocaleString('fr-BE')}/10 en moyenne`
                            }}</span>
                        </Link>
                    </li>
                </ul>
            </nav>

            <ExerciseCard :scenario="scenario" :remaining="remaining" :action="route('improve.store')" :skill="chosenSkill" draft-name="improve" />
        </div>
    </AppLayout>
</template>
