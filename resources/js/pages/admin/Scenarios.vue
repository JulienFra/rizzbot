<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Scenario {
    id: number;
    title: string;
    context: string;
    difficulty: number;
    skill_focus_id: number;
    match_gender: string;
    is_active: boolean;
    attempts_count: number;
}

const props = defineProps<{
    scenarios: Scenario[];
    skills: { id: number; name: string }[];
    genders: { value: string; label: string }[];
}>();

const blank = () => ({
    title: '',
    context: '',
    difficulty: 1,
    skill_focus_id: props.skills[0]?.id ?? 0,
    match_gender: 'any',
    is_active: true,
});

const form = useForm(blank());
const editing = ref<number | null>(null);
const deleteError = computed(() => (usePage().props.errors as Record<string, string>).scenario);
const field = 'w-full rounded-md border border-input bg-background px-3 py-2 text-sm';

function edit(scenario: Scenario) {
    editing.value = scenario.id;
    Object.assign(form, {
        title: scenario.title,
        context: scenario.context,
        difficulty: scenario.difficulty,
        skill_focus_id: scenario.skill_focus_id,
        match_gender: scenario.match_gender,
        is_active: scenario.is_active,
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function reset() {
    editing.value = null;
    form.clearErrors();
    Object.assign(form, blank());
}

function save() {
    const options = { preserveScroll: true, onSuccess: reset };
    if (editing.value === null) form.post(route('admin.scenarios.store'), options);
    else form.put(route('admin.scenarios.update', editing.value), options);
}

function remove(scenario: Scenario) {
    if (window.confirm(`Supprimer « ${scenario.title} » ?`)) router.delete(route('admin.scenarios.destroy', scenario.id), { preserveScroll: true });
}
</script>

<template>
    <Head title="Scénarios" />

    <AppLayout :breadcrumbs="[{ title: 'Scénarios', href: '/admin/scenarios' }]">
        <div class="flex max-w-3xl flex-col gap-4 p-4">
            <Card>
                <CardHeader>
                    <CardTitle class="text-base">{{ editing === null ? 'Nouveau scénario' : 'Modifier le scénario' }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form class="flex flex-col gap-3" @submit.prevent="save">
                        <Label for="title">Titre</Label>
                        <Input id="title" v-model="form.title" maxlength="100" />
                        <InputError :message="form.errors.title" />

                        <Label for="context">Situation</Label>
                        <textarea id="context" v-model="form.context" rows="3" maxlength="1000" :class="field" />
                        <InputError :message="form.errors.context" />

                        <div class="grid gap-3 sm:grid-cols-3">
                            <label class="text-sm">
                                Difficulté
                                <select v-model.number="form.difficulty" :class="field">
                                    <option v-for="n in 3" :key="n" :value="n">{{ n }}</option>
                                </select>
                            </label>
                            <label class="text-sm">
                                Compétence
                                <select v-model.number="form.skill_focus_id" :class="field">
                                    <option v-for="skill in skills" :key="skill.id" :value="skill.id">{{ skill.name }}</option>
                                </select>
                            </label>
                            <label class="text-sm">
                                Interlocuteur
                                <select v-model="form.match_gender" :class="field">
                                    <option v-for="g in genders" :key="g.value" :value="g.value">{{ g.label }}</option>
                                </select>
                            </label>
                        </div>

                        <label class="flex items-center gap-2 text-sm"><input v-model="form.is_active" type="checkbox" /> Actif</label>

                        <div class="flex gap-2">
                            <Button type="submit" :disabled="form.processing">Enregistrer</Button>
                            <Button v-if="editing !== null" type="button" variant="ghost" @click="reset">Annuler</Button>
                        </div>
                    </form>
                </CardContent>
            </Card>

            <p v-if="deleteError" class="text-sm text-destructive" role="alert">{{ deleteError }}</p>

            <Card>
                <CardContent class="divide-y pt-4">
                    <div v-for="scenario in scenarios" :key="scenario.id" class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                        <div class="min-w-0 flex-1">
                            <p class="font-medium">
                                {{ scenario.title }}
                                <span v-if="!scenario.is_active" class="ml-1 rounded bg-muted px-1.5 text-xs">inactif</span>
                            </p>
                            <p class="text-muted-foreground">Difficulté {{ scenario.difficulty }} · joué {{ scenario.attempts_count }} fois</p>
                        </div>
                        <Button type="button" size="sm" variant="outline" @click="edit(scenario)">Modifier</Button>
                        <Button type="button" size="sm" variant="ghost" class="text-destructive" @click="remove(scenario)">Supprimer</Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
