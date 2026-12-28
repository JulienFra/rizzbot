<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router, usePoll } from '@inertiajs/vue3';
import { reactive } from 'vue';

interface Call {
    id: number;
    at: string;
    user: string | null;
    feature: string;
    model: string;
    fake: boolean;
    prompt_tokens: number;
    completion_tokens: number;
    cost_usd: number;
    duration_ms: number;
    error: string | null;
}

const props = defineProps<{
    calls: { data: Call[]; total: number; current_page: number; last_page: number; prev_page_url: string | null; next_page_url: string | null };
    filters: { user: number | null; feature: string | null; result: string | null };
    users: { id: number; name: string }[];
    features: { value: string; label: string }[];
    errorTypes: { value: string; label: string }[];
}>();

const form = reactive({ user: props.filters.user ?? '', feature: props.filters.feature ?? '', result: props.filters.result ?? '' });

// New calls show up by themselves.
usePoll(5000, { only: ['calls'] });

function apply() {
    const query = Object.fromEntries(Object.entries(form).filter(([, value]) => value !== ''));
    router.get(route('admin.calls'), query, { preserveState: true, preserveScroll: true, replace: true });
}

function reset() {
    Object.assign(form, { user: '', feature: '', result: '' });
    apply();
}

const date = (iso: string) =>
    new Date(iso).toLocaleString('fr-BE', { day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit', second: '2-digit' });
const seconds = (ms: number) => `${(ms / 1000).toLocaleString('fr-BE', { minimumFractionDigits: 1, maximumFractionDigits: 1 })} s`;
const field = 'h-9 w-full rounded-md border border-input bg-background px-2 text-sm';
</script>

<template>
    <Head title="Journal IA" />

    <AppLayout :breadcrumbs="[{ title: 'Journal IA', href: '/admin/calls' }]">
        <div class="flex flex-col gap-4 p-4">
            <p class="text-sm text-muted-foreground">
                Un appel par ligne, le plus récent en haut. La liste se met à jour toutes les 5 secondes. Les textes envoyés et reçus ne sont jamais
                enregistrés.
            </p>

            <div class="grid gap-3 sm:grid-cols-[1fr_1fr_1fr_auto] sm:items-end">
                <div class="grid gap-1.5">
                    <Label for="user">Personne</Label>
                    <select id="user" v-model="form.user" :class="field" @change="apply">
                        <option value="">Toutes</option>
                        <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
                    </select>
                </div>
                <div class="grid gap-1.5">
                    <Label for="feature">Fonction</Label>
                    <select id="feature" v-model="form.feature" :class="field" @change="apply">
                        <option value="">Toutes</option>
                        <option v-for="f in features" :key="f.value" :value="f.value">{{ f.label }}</option>
                    </select>
                </div>
                <div class="grid gap-1.5">
                    <Label for="result">Résultat</Label>
                    <select id="result" v-model="form.result" :class="field" @change="apply">
                        <option value="">Tous</option>
                        <option value="success">Réussis</option>
                        <option value="failed">Échecs</option>
                        <option v-for="e in errorTypes" :key="e.value" :value="e.value">Échec : {{ e.label }}</option>
                    </select>
                </div>
                <Button variant="outline" @click="reset">Effacer les filtres</Button>
            </div>

            <Card>
                <CardContent class="overflow-x-auto pt-6">
                    <table v-if="calls.data.length" class="w-full whitespace-nowrap text-right text-sm tabular-nums">
                        <thead class="text-muted-foreground">
                            <tr>
                                <th class="py-1 text-left font-medium">Date</th>
                                <th class="px-3 text-left font-medium">Personne</th>
                                <th class="px-3 text-left font-medium">Fonction</th>
                                <th class="px-3 text-left font-medium">Résultat</th>
                                <th class="px-3 font-medium">Coût</th>
                                <th class="px-3 font-medium">Jetons entrée</th>
                                <th class="px-3 font-medium">Jetons sortie</th>
                                <th class="px-3 font-medium">Durée</th>
                                <th class="pl-3 text-left font-medium">Modèle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="c in calls.data" :key="c.id" class="border-t">
                                <td class="py-2 text-left">{{ date(c.at) }}</td>
                                <td class="px-3 text-left">{{ c.user ?? '—' }}</td>
                                <td class="px-3 text-left">{{ c.feature }}</td>
                                <td class="px-3 text-left" :class="c.error ? 'font-medium text-destructive' : ''">{{ c.error ?? 'Réussi' }}</td>
                                <td class="px-3">{{ c.cost_usd.toFixed(6) }} $</td>
                                <td class="px-3">{{ c.prompt_tokens }}</td>
                                <td class="px-3">{{ c.completion_tokens }}</td>
                                <td class="px-3">{{ seconds(c.duration_ms) }}</td>
                                <td class="pl-3 text-left">{{ c.model }}<span v-if="c.fake" class="text-muted-foreground"> (coût fictif)</span></td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-else class="text-sm text-muted-foreground">Aucun appel ne correspond.</p>
                </CardContent>
            </Card>

            <div class="flex items-center justify-between gap-3 text-sm">
                <span class="text-muted-foreground"
                    >{{ calls.total }} appel{{ calls.total > 1 ? 's' : '' }}, page {{ calls.current_page }} sur {{ calls.last_page }}</span
                >
                <div class="flex gap-2">
                    <Button v-if="calls.prev_page_url" as-child variant="outline" size="sm"
                        ><Link :href="calls.prev_page_url">Plus récents</Link></Button
                    >
                    <Button v-if="calls.next_page_url" as-child variant="outline" size="sm"
                        ><Link :href="calls.next_page_url">Plus anciens</Link></Button
                    >
                </div>
            </div>
        </div>
    </AppLayout>
</template>
