<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps<{
    scenario: { id: number; title: string; context: string; difficulty: number; skill: string } | null;
    attempts: { id: number; title: string; total: number; played_on: string }[];
    skills: { slug: string; name: string }[];
    chosenSkill: string | null;
    premium: boolean;
    remaining: number;
    demo: boolean;
}>();

const DRAFT = 'rizzbot.training.draft';

function readDraft(): string {
    try {
        return localStorage.getItem(DRAFT) ?? '';
    } catch {
        return '';
    }
}

const form = useForm({ answer: readDraft() });
const errors = computed(() => usePage().props.errors as Record<string, string>);

function saveDraft(answer: string) {
    try {
        if (answer) localStorage.setItem(DRAFT, answer);
        else localStorage.removeItem(DRAFT);
    } catch {
        // Private browsing: the draft only stays in the page.
    }
}

watch(() => form.answer, saveDraft);

function submit() {
    form.transform((data) => ({ ...data, scenario_id: props.scenario?.id, ...(props.chosenSkill ? { skill: props.chosenSkill } : {}) })).post(
        route('training.store'),
        {
            // Stay in place on an error, start at the top of the result page.
            preserveScroll: 'errors',
            onSuccess: (page) => {
                // An AI failure comes back with errors: keep the draft then.
                if (!Object.keys(page.props.errors as object).length) saveDraft('');
            },
        },
    );
}

function chooseSkill(event: Event) {
    const skill = (event.target as HTMLSelectElement).value;
    router.get(route('training.index'), skill ? { skill } : {}, { preserveState: true, preserveScroll: true, replace: true });
}

const levels = ['', 'Facile', 'Moyen', 'Difficile'];
const date = (day: string) => new Date(`${day}T12:00:00`).toLocaleDateString('fr-BE');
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

            <div v-if="premium && remaining > 0" class="flex flex-col gap-2">
                <Label for="skill">Compétence à travailler</Label>
                <select
                    id="skill"
                    :value="chosenSkill ?? ''"
                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                    @change="chooseSkill"
                >
                    <option value="">Au choix du coach (ta plus faible)</option>
                    <option v-for="s in skills" :key="s.slug" :value="s.slug">{{ s.name }}</option>
                </select>
                <InputError :message="errors.skill" />
            </div>
            <p v-else-if="!premium" class="text-sm text-muted-foreground">
                Le coach choisit ta compétence la plus faible. Avec
                <Link :href="route('pricing')" class="underline underline-offset-4">Premium</Link>, c'est toi qui choisis.
            </p>

            <Card v-if="scenario">
                <CardHeader>
                    <CardTitle class="text-base">{{ scenario.title }}</CardTitle>
                    <p class="text-xs text-muted-foreground">{{ levels[scenario.difficulty] }} · Compétence travaillée : {{ scenario.skill }}</p>
                </CardHeader>
                <CardContent class="flex flex-col gap-4">
                    <p class="whitespace-pre-line rounded-lg bg-muted p-3 text-sm">{{ scenario.context }}</p>

                    <p v-if="errors.ai" class="text-sm text-destructive" role="alert">{{ errors.ai }}</p>
                    <form v-if="remaining > 0" class="flex flex-col gap-2" @submit.prevent="submit">
                        <p class="text-sm font-medium">Vous parlez à une IA. Ses réponses peuvent contenir des erreurs.</p>
                        <Label for="answer">Ta réponse</Label>
                        <textarea
                            id="answer"
                            v-model="form.answer"
                            rows="4"
                            required
                            minlength="10"
                            maxlength="500"
                            aria-describedby="answer-help"
                            class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                        />
                        <p id="answer-help" class="text-xs text-muted-foreground">{{ form.answer.length }}/500, 10 caractères minimum.</p>
                        <InputError :message="errors.answer || errors.scenario_id" />
                        <div class="flex flex-wrap items-center gap-3">
                            <Button type="submit" :disabled="form.processing">
                                {{ form.processing ? 'Le coach réfléchit…' : 'Envoyer au coach' }}
                            </Button>
                            <span class="text-sm text-muted-foreground">Il te reste {{ remaining }} Rizz aujourd'hui.</span>
                        </div>
                    </form>
                    <p v-else class="text-sm font-medium">
                        Tu as fini pour aujourd'hui. Reviens demain pour cet exercice, ou
                        <Link :href="route('pricing')" class="underline underline-offset-4">passe Premium</Link>.
                    </p>
                </CardContent>
            </Card>
            <p v-else class="text-sm text-muted-foreground">Aucun exercice disponible pour le moment.</p>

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
