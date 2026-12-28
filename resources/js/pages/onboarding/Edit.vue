<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

interface Option {
    value: string;
    label: string;
}

const props = defineProps<{
    profile: {
        display_name: string;
        age: number;
        looking_for: string;
        looking_for_consent: boolean;
        interests: string[];
        humor_style: string;
        bio: string | null;
        goal: string;
    } | null;
    lookingFor: Option[];
    humorStyles: Option[];
    goals: Option[];
}>();

const form = useForm({
    display_name: props.profile?.display_name ?? '',
    age: props.profile?.age ?? ('' as number | ''),
    // Neutral by default: a precise answer is a choice, with consent.
    looking_for: props.profile?.looking_for ?? 'everyone',
    looking_for_consent: props.profile?.looking_for_consent ?? false,
    interests: props.profile?.interests.join(', ') ?? '',
    humor_style: props.profile?.humor_style ?? props.humorStyles[0].value,
    bio: props.profile?.bio ?? '',
    goal: props.profile?.goal ?? props.goals[0].value,
});

const errors = computed(() => usePage().props.errors as Record<string, string>);
const interestError = computed(() => errors.value.interests ?? Object.entries(errors.value).find(([key]) => key.startsWith('interests.'))?.[1]);

function submit() {
    form.transform((data) => ({
        ...data,
        interests: data.interests
            .split(',')
            .map((tag) => tag.trim())
            .filter(Boolean),
    })).put(route('onboarding.update'), { preserveScroll: true });
}

const field = 'w-full rounded-md border border-input bg-background px-3 py-2 text-sm';
const title = props.profile ? 'Mon profil de rencontre' : 'Bienvenue sur RizzBot';
</script>

<template>
    <Head :title="title" />

    <AppLayout :breadcrumbs="[{ title: 'Profil de rencontre', href: '/onboarding' }]">
        <form class="flex w-full max-w-2xl flex-col gap-5 p-4" @submit.prevent="submit">
            <div>
                <h1 class="text-xl font-semibold">{{ title }}</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Le coach s'en sert pour choisir tes exercices et écrire des accroches qui te ressemblent.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-[1fr_8rem]">
                <div class="grid content-start gap-2">
                    <Label for="display_name">Ton prénom</Label>
                    <Input id="display_name" v-model="form.display_name" required maxlength="40" autocomplete="given-name" />
                    <InputError :message="errors.display_name" />
                </div>
                <div class="grid content-start gap-2">
                    <Label for="age">Ton âge</Label>
                    <Input id="age" v-model="form.age" type="number" required min="18" max="99" />
                    <InputError :message="errors.age" />
                </div>
            </div>

            <fieldset class="grid gap-2">
                <legend class="mb-2 text-sm font-medium">Je veux m'entraîner à parler à…</legend>
                <label v-for="o in lookingFor" :key="o.value" class="flex items-center gap-2 text-sm">
                    <input v-model="form.looking_for" type="radio" name="looking_for" :value="o.value" />
                    {{ o.value === 'everyone' ? 'Tout le monde, ou je préfère ne pas préciser' : o.label }}
                </label>
                <InputError :message="errors.looking_for" />

                <div v-if="form.looking_for !== 'everyone'" class="rounded-md border p-3">
                    <label class="flex items-start gap-2 text-sm">
                        <input v-model="form.looking_for_consent" type="checkbox" class="mt-1" aria-describedby="consent-help" />
                        J'accepte que RizzBot enregistre ce choix pour sélectionner mes exercices.
                    </label>
                    <p id="consent-help" class="mt-2 text-xs text-muted-foreground">
                        Ce choix peut révéler ton orientation sexuelle. Il n'est jamais envoyé à l'IA. Tu peux revenir à « Tout le monde » quand tu
                        veux.
                        <Link :href="`${route('legal')}#confidentialite`" class="underline underline-offset-4">En savoir plus</Link>
                    </p>
                    <InputError class="mt-2" :message="errors.looking_for_consent" />
                </div>
            </fieldset>

            <div class="grid gap-2">
                <Label for="interests">Tes centres d'intérêt</Label>
                <Input id="interests" v-model="form.interests" required aria-describedby="interests-help" placeholder="escalade, cuisine, cinéma" />
                <p id="interests-help" class="text-xs text-muted-foreground">De 3 à 10, séparés par des virgules.</p>
                <InputError :message="interestError" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid content-start gap-2">
                    <Label for="humor_style">Ton humour</Label>
                    <select id="humor_style" v-model="form.humor_style" :class="field">
                        <option v-for="o in humorStyles" :key="o.value" :value="o.value">{{ o.label }}</option>
                    </select>
                    <InputError :message="errors.humor_style" />
                </div>
                <div class="grid content-start gap-2">
                    <Label for="goal">Ce que tu cherches</Label>
                    <select id="goal" v-model="form.goal" :class="field">
                        <option v-for="o in goals" :key="o.value" :value="o.value">{{ o.label }}</option>
                    </select>
                    <InputError :message="errors.goal" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="bio">Ta bio (facultatif)</Label>
                <textarea id="bio" v-model="form.bio" rows="4" maxlength="500" :class="field" aria-describedby="bio-help" />
                <p id="bio-help" class="text-xs text-muted-foreground">
                    {{ form.bio.length }}/500. Elle est envoyée à l'IA pour l'Opener : pas de coordonnées ni d'informations sensibles.
                </p>
                <InputError :message="errors.bio" />
            </div>

            <Button type="submit" class="self-start" :disabled="form.processing">{{ profile ? 'Enregistrer' : 'Commencer' }}</Button>
        </form>
    </AppLayout>
</template>
