<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps<{
    matches: { id: number; nickname: string; platform: string; openers: number; expires: string }[];
    platforms: { value: string; label: string }[];
    tones: { value: string; label: string }[];
    premium: boolean;
    remaining: number;
    demo: boolean;
}>();

const DRAFT = 'rizzbot.opener.draft';
const empty = { nickname: '', platform: props.platforms[0].value, tone: '', bio: '', interests: '', prompts: '' };

function readDraft(): typeof empty {
    try {
        return { ...empty, ...JSON.parse(localStorage.getItem(DRAFT) ?? '{}') };
    } catch {
        return empty;
    }
}

const form = useForm(readDraft());
const errors = computed(() => usePage().props.errors as Record<string, string>);
const interestError = computed(() => errors.value.interests ?? Object.entries(errors.value).find(([key]) => key.startsWith('interests.'))?.[1]);

watch(
    () => form.data(),
    (data) => {
        try {
            localStorage.setItem(DRAFT, JSON.stringify(data));
        } catch {
            // Private browsing: the draft only stays in the page.
        }
    },
    { deep: true },
);

function submit() {
    form.transform((data) => ({
        ...data,
        // The server refuses this field for a free user.
        tone: props.premium && data.tone ? data.tone : undefined,
        interests: data.interests
            .split(',')
            .map((tag) => tag.trim())
            .filter(Boolean),
    })).post(route('openers.store'), {
        preserveScroll: true,
        onSuccess: (page) => {
            // A refusal or an AI failure comes back with errors: keep the draft then.
            if (!(page.props.errors as Record<string, string>).ai) {
                try {
                    localStorage.removeItem(DRAFT);
                } catch {
                    // Nothing to remove.
                }
            }
        },
    });
}

const date = (day: string) => new Date(`${day}T12:00:00`).toLocaleDateString('fr-BE');
const field = 'w-full rounded-md border border-input bg-background px-3 py-2 text-sm';
</script>

<template>
    <Head title="Opener" />

    <AppLayout :breadcrumbs="[{ title: 'Opener', href: '/openers' }]">
        <div class="flex max-w-2xl flex-col gap-4 p-4">
            <p class="text-sm">
                Tu ne sais pas quoi écrire à un match ? Recopie son profil : RizzBot te propose 3 premiers messages. Tu en copies un, tu l'envoies
                toi-même dans ton application, puis tu notes ici si on t'a répondu.
            </p>
            <p v-if="demo" class="rounded-md border border-dashed px-3 py-2 text-sm">
                Mode démonstration : aucune IA n'est branchée, les trois accroches sont toujours les mêmes et ne tiennent pas compte du profil.
            </p>
            <div class="flex items-center justify-between gap-2">
                <p class="text-sm text-muted-foreground">Il te reste {{ remaining }} génération(s) aujourd'hui.</p>
                <Link :href="route('openers.stats')" class="text-sm underline underline-offset-4">Mes statistiques</Link>
            </div>

            <Card>
                <CardHeader><CardTitle class="text-base">Le profil de ton match</CardTitle></CardHeader>
                <CardContent class="flex flex-col gap-3">
                    <p class="text-sm font-medium">Vous parlez à une IA. Ses réponses peuvent contenir des erreurs.</p>
                    <p class="text-sm text-muted-foreground">Pas de nom complet, pas de coordonnées, pas de photo.</p>
                    <form class="flex flex-col gap-3" @submit.prevent="submit">
                        <Label for="nickname">Prénom ou pseudo</Label>
                        <Input id="nickname" v-model="form.nickname" maxlength="40" />
                        <InputError :message="errors.nickname" />

                        <Label for="platform">Application</Label>
                        <select id="platform" v-model="form.platform" :class="field">
                            <option v-for="p in platforms" :key="p.value" :value="p.value">{{ p.label }}</option>
                        </select>
                        <InputError :message="errors.platform" />

                        <Label for="bio">Sa bio</Label>
                        <textarea id="bio" v-model="form.bio" rows="4" maxlength="1000" :class="field" />
                        <InputError :message="errors.bio" />

                        <Label for="interests">Ses centres d'intérêt (séparés par des virgules)</Label>
                        <Input id="interests" v-model="form.interests" />
                        <InputError :message="interestError" />

                        <Label for="prompts">Ses réponses aux questions du profil</Label>
                        <textarea id="prompts" v-model="form.prompts" rows="3" maxlength="1000" :class="field" />
                        <InputError :message="errors.prompts" />

                        <template v-if="premium">
                            <Label for="tone">Ton des accroches</Label>
                            <select id="tone" v-model="form.tone" :class="field">
                                <option value="">Trois tons différents</option>
                                <option v-for="t in tones" :key="t.value" :value="t.value">{{ t.label }}</option>
                            </select>
                            <InputError :message="errors.tone" />
                        </template>
                        <p v-else class="text-sm text-muted-foreground">
                            Tu reçois trois tons différents. Avec
                            <Link :href="route('pricing')" class="underline underline-offset-4">Premium</Link>, tu choisis le ton.
                        </p>

                        <p v-if="errors.ai" class="text-sm text-destructive" role="alert">{{ errors.ai }}</p>
                        <Button type="submit" class="self-start" :disabled="form.processing || remaining === 0">
                            {{ form.processing ? 'Le coach réfléchit…' : 'Générer des accroches' }}
                        </Button>
                        <p v-if="remaining === 0" class="text-sm text-muted-foreground">
                            Limite du jour atteinte. Reviens demain ou
                            <Link :href="route('pricing')" class="underline underline-offset-4">passe Premium</Link>.
                        </p>
                    </form>
                </CardContent>
            </Card>

            <Card>
                <CardHeader><CardTitle class="text-base">Mes matchs (30 jours)</CardTitle></CardHeader>
                <CardContent>
                    <p v-if="!matches.length" class="text-sm text-muted-foreground">Aucun match pour le moment.</p>
                    <ul class="divide-y">
                        <li v-for="m in matches" :key="m.id">
                            <Link :href="route('openers.show', m.id)" class="flex justify-between gap-2 py-2 text-sm hover:underline">
                                <span>{{ m.nickname }} · {{ m.platform }}</span>
                                <span class="text-muted-foreground">{{ m.openers }} accroches · effacé le {{ date(m.expires) }}</span>
                            </Link>
                        </li>
                    </ul>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
