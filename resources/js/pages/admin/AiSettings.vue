<script setup lang="ts">
import AiBadge from '@/components/AiBadge.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps<{
    simulation: string;
    options: { value: string; label: string }[];
    driver: string;
    model: string | null;
    reply: string | null;
}>();

const DRAFT = 'rizzbot.admin.draft';

function readDraft(): string {
    try {
        return localStorage.getItem(DRAFT) ?? '';
    } catch {
        return '';
    }
}

const simulationForm = useForm({ simulation: props.simulation });
const testForm = useForm({ message: readDraft() });
const aiError = computed(() => (usePage().props.errors as Record<string, string>).ai);

watch(
    () => testForm.message,
    (message) => {
        try {
            localStorage.setItem(DRAFT, message);
        } catch {
            // Private browsing: the draft only stays in the page.
        }
    },
);

const save = () => simulationForm.put(route('admin.simulation'), { preserveScroll: true });
const send = () => testForm.post(route('admin.test'), { preserveScroll: true });
</script>

<template>
    <Head title="Réglages IA" />

    <AppLayout :breadcrumbs="[{ title: 'Réglages IA', href: '/admin/settings' }]">
        <div class="flex max-w-xl flex-col gap-4 p-4">
            <p class="text-sm text-muted-foreground">
                Fournisseur : {{ driver }}<span v-if="model"> · modèle : {{ model }}</span>
            </p>

            <Card>
                <CardHeader><CardTitle class="text-base">Simulateur de pannes</CardTitle></CardHeader>
                <CardContent>
                    <form class="flex flex-col gap-3" @submit.prevent="save">
                        <Label for="simulation">Panne simulée pour tous les utilisateurs</Label>
                        <select
                            id="simulation"
                            v-model="simulationForm.simulation"
                            class="h-10 rounded-md border border-input bg-background px-3 text-sm"
                        >
                            <option v-for="option in options" :key="option.value" :value="option.value">{{ option.label }}</option>
                        </select>
                        <InputError :message="simulationForm.errors.simulation" />
                        <Button type="submit" class="self-start" :disabled="simulationForm.processing">Enregistrer</Button>
                        <p v-if="props.simulation !== 'none'" class="text-sm font-medium text-destructive">
                            Une panne est simulée : pense à la désactiver après la démo.
                        </p>
                    </form>
                </CardContent>
            </Card>

            <Card>
                <CardHeader><CardTitle class="text-base">Tester le coach</CardTitle></CardHeader>
                <CardContent class="flex flex-col gap-3">
                    <p class="text-sm text-muted-foreground">
                        Vous parlez à une IA. Ses réponses peuvent contenir des erreurs. Ne saisis aucune donnée personnelle.
                    </p>
                    <form class="flex flex-col gap-3" @submit.prevent="send">
                        <Label for="message">Message</Label>
                        <Input id="message" v-model="testForm.message" maxlength="200" />
                        <InputError :message="testForm.errors.message" />
                        <p v-if="aiError" class="text-sm text-destructive" role="alert">{{ aiError }}</p>
                        <Button type="submit" class="self-start" :disabled="testForm.processing">
                            {{ testForm.processing ? 'Le coach réfléchit…' : 'Envoyer' }}
                        </Button>
                    </form>
                    <div v-if="reply" class="flex flex-col items-start gap-2 rounded-md border p-3">
                        <AiBadge />
                        <p class="text-sm">{{ reply }}</p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
