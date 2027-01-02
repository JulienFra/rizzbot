<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { useDraft } from '@/composables/useDraft';
import type { Exercise, SharedData } from '@/types';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

// A situation and the answer form, shared by "Rizz du jour" and "S'améliorer".
const props = defineProps<{
    scenario: Exercise | null;
    remaining: number;
    action: string;
    draftName: string;
    skill?: string;
}>();

const page = usePage<SharedData>();
const draft = useDraft(props.draftName);
const form = useForm({ answer: draft.read() });
const errors = computed(() => page.props.errors as unknown as Record<string, string>);

watch(() => form.answer, draft.save);

function submit() {
    form.transform((data) => ({ ...data, scenario_id: props.scenario?.id, ...(props.skill ? { skill: props.skill } : {}) })).post(props.action, {
        // Stay in place on an error, start at the top of the result page.
        preserveScroll: 'errors',
        onSuccess: (next) => {
            // An AI failure comes back with errors: keep the draft then.
            if (!Object.keys(next.props.errors as object).length) draft.save('');
        },
    });
}

const levels = ['', 'Facile', 'Moyen', 'Difficile'];
</script>

<template>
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
                <InputError :message="errors.answer || errors.scenario_id || errors.skill" />
                <div class="flex flex-wrap items-center gap-3">
                    <Button type="submit" :disabled="form.processing">
                        {{ form.processing ? 'Le coach réfléchit…' : 'Envoyer au coach' }}
                    </Button>
                    <span class="text-sm text-muted-foreground">Il te reste {{ remaining }} Rizz aujourd'hui.</span>
                </div>
            </form>
            <p v-else class="text-sm font-medium">
                Tu as fini pour aujourd'hui. Reviens demain pour cet exercice<template v-if="!page.props.premium"
                    >, ou <Link :href="route('pricing')" class="underline underline-offset-4">passe Premium</Link></template
                >.
            </p>
        </CardContent>
    </Card>
    <p v-else class="text-sm text-muted-foreground">Aucun exercice disponible pour le moment.</p>
</template>
