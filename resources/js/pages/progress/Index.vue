<script setup lang="ts">
import SkillChart from '@/components/SkillChart.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowDown, ArrowRight, ArrowUp } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Skill {
    name: string;
    points: { day: string; score: number }[];
    week: number | null;
    previous: number | null;
}

const props = defineProps<{
    summary: { attempts: number; streak: number; best: number | null; average: number | null; level: string | null };
    skills: Skill[];
    weakest: string | null;
    today: string;
}>();

const range = ref<7 | 30>(30);

const days = computed(() => {
    const end = new Date(`${props.today}T12:00:00Z`);
    return Array.from({ length: range.value }, (_, i) => new Date(end.getTime() - (range.value - 1 - i) * 86_400_000).toISOString().slice(0, 10));
});
const playedDays = computed(() =>
    [...new Set(props.skills.flatMap((s) => s.points.map((p) => p.day)))]
        .filter((d) => days.value.includes(d))
        .sort()
        .reverse(),
);

const number = (value: number | null | undefined) => (value === null || value === undefined ? '—' : value.toLocaleString('fr-BE'));
const date = (day: string) => new Date(`${day}T12:00:00`).toLocaleDateString('fr-BE', { day: '2-digit', month: '2-digit' });

function trend(skill: Skill) {
    if (skill.week === null || skill.previous === null) return null;
    const change = Math.round((skill.week - skill.previous) * 10) / 10;
    const text = `${change > 0 ? '+' : ''}${number(change)}`;
    return { text, icon: change > 0 ? ArrowUp : change < 0 ? ArrowDown : ArrowRight };
}

const tiles = computed(() => [
    { label: 'Niveau', value: props.summary.level ?? '—' },
    { label: 'Série', value: `${props.summary.streak} jour${props.summary.streak > 1 ? 's' : ''}` },
    { label: 'Meilleure note', value: props.summary.best === null ? '—' : `${props.summary.best}/100` },
    { label: 'Rizz joués', value: String(props.summary.attempts) },
]);
</script>

<template>
    <Head title="Mon évolution" />

    <AppLayout :breadcrumbs="[{ title: 'Mon évolution', href: '/evolution' }]">
        <div class="flex w-full max-w-5xl flex-col gap-4 p-4">
            <Card v-if="!summary.attempts">
                <CardContent class="flex flex-col items-start gap-3 pt-6">
                    <p class="text-sm">Tes courbes apparaîtront ici après ton premier Rizz.</p>
                    <Button as-child><Link :href="route('training.index')">Jouer le Rizz du jour</Link></Button>
                </CardContent>
            </Card>

            <template v-else>
                <dl class="grid grid-cols-2 gap-3 md:grid-cols-4">
                    <div v-for="t in tiles" :key="t.label" class="rounded-xl border p-4">
                        <dt class="text-xs text-muted-foreground">{{ t.label }}</dt>
                        <dd class="mt-1 text-xl font-semibold">{{ t.value }}</dd>
                    </div>
                </dl>
                <p class="text-xs text-muted-foreground">
                    Le niveau vient de la moyenne de tes 10 derniers Rizz ({{ summary.average }}/100) : Débutant sous 40, Confirmé de 40 à 69, Rizz
                    Master à partir de 70.
                </p>

                <div v-if="weakest" class="flex flex-wrap items-center justify-between gap-3 rounded-xl border bg-muted p-4 text-sm">
                    <p>
                        <strong>À travailler : {{ weakest }}.</strong> C'est ta moyenne la plus basse sur 30 jours.
                    </p>
                    <Button as-child size="sm"><Link :href="route('training.index')">S'entraîner</Link></Button>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-semibold">Moyenne par compétence</h2>
                    <div class="flex rounded-md border p-0.5 text-sm" role="group" aria-label="Période">
                        <button
                            v-for="r in [7, 30] as const"
                            :key="r"
                            type="button"
                            class="rounded px-3 py-1"
                            :class="range === r ? 'bg-primary text-primary-foreground' : ''"
                            :aria-pressed="range === r"
                            @click="range = r"
                        >
                            {{ r }} jours
                        </button>
                    </div>
                </div>

                <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                    <Card v-for="s in skills" :key="s.name">
                        <CardHeader class="pb-3">
                            <CardTitle class="text-base">{{ s.name }}</CardTitle>
                            <div class="text-xs text-muted-foreground">
                                <p>{{ s.week === null ? 'Pas joué cette semaine' : `Cette semaine : ${number(s.week)}/10` }}</p>
                                <p v-if="trend(s)" class="mt-1 flex items-center gap-1">
                                    <component :is="trend(s)!.icon" class="size-3.5 shrink-0" aria-hidden="true" />
                                    {{ trend(s)!.text }} sur la semaine d'avant
                                </p>
                                <p v-else class="mt-1">Pas encore de comparaison</p>
                            </div>
                        </CardHeader>
                        <CardContent><SkillChart :name="s.name" :points="s.points" :days="days" /></CardContent>
                    </Card>
                </div>
                <p class="text-xs text-muted-foreground">« Cette semaine » : les 7 derniers jours, aujourd'hui compris.</p>

                <details class="text-sm">
                    <summary class="cursor-pointer underline underline-offset-4">Voir les chiffres</summary>
                    <div class="mt-3 overflow-x-auto">
                        <table class="w-full min-w-[32rem] text-left tabular-nums">
                            <thead>
                                <tr class="border-b">
                                    <th class="py-2 pr-3 font-medium">Jour</th>
                                    <th v-for="s in skills" :key="s.name" class="py-2 pr-3 font-medium">{{ s.name }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="d in playedDays" :key="d" class="border-b">
                                    <td class="py-1.5 pr-3">{{ date(d) }}</td>
                                    <td v-for="s in skills" :key="s.name" class="py-1.5 pr-3">
                                        {{ number(s.points.find((p) => p.day === d)?.score) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </details>
            </template>
        </div>
    </AppLayout>
</template>
