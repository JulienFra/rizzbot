<script setup lang="ts">
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

interface Figures {
    calls: number;
    prompt_tokens: number;
    completion_tokens: number;
    cost_usd: number;
    failures: number;
}

const props = defineProps<{
    days: (Figures & { day: string })[];
    users: (Figures & { id: number; name: string; tier: string | null })[];
    actions: { feature: string; label: string; actions: number; average_usd: number | null }[];
    credit: { spent_usd: number; spent_eur: number; cap_eur: number };
    hasDemoData: boolean;
    pricing: { name: string; price_eur: number; max_cost_eur: number | null; margin_eur: number | null; margin_rate: number | null }[];
}>();

const maxCost = computed(() => Math.max(...props.days.map((d) => d.cost_usd), 0));
const activeDays = computed(() => props.days.filter((d) => d.calls > 0).reverse());

const usd = (value: number) => `${value.toFixed(6)} $`;
const eur = (value: number | null, digits = 2) => (value === null ? '—' : `${value.toFixed(digits)} €`);
const date = (day: string) => new Date(`${day}T12:00:00`).toLocaleDateString('fr-BE', { day: '2-digit', month: '2-digit' });
const rate = (row: Figures) => (row.calls ? `${Math.round((100 * row.failures) / row.calls)} %` : '—');
const height = (cost: number) => (maxCost.value > 0 ? `${(100 * cost) / maxCost.value}%` : '0%');
</script>

<template>
    <Head title="Coûts IA" />

    <AppLayout :breadcrumbs="[{ title: 'Coûts IA', href: '/admin/costs' }]">
        <div class="flex flex-col gap-4 p-4">
            <p v-if="hasDemoData" class="text-sm text-muted-foreground">
                Le journal contient des appels de démonstration (modèle fictif). Ils figurent dans les tableaux, pas dans le crédit ni dans les coûts
                moyens.
            </p>

            <div class="grid gap-4 md:grid-cols-3">
                <Card>
                    <CardHeader><CardTitle class="text-base">Crédit consommé</CardTitle></CardHeader>
                    <CardContent>
                        <p class="text-2xl font-semibold">{{ credit.spent_eur.toFixed(4) }} € / {{ credit.cap_eur.toFixed(2) }} €</p>
                        <p class="text-sm text-muted-foreground">{{ usd(credit.spent_usd) }} dépensés</p>
                    </CardContent>
                </Card>
                <Card v-for="action in actions" :key="action.feature">
                    <CardHeader
                        ><CardTitle class="text-base">Coût moyen : {{ action.label }}</CardTitle></CardHeader
                    >
                    <CardContent>
                        <p class="text-2xl font-semibold">{{ action.average_usd === null ? '—' : usd(action.average_usd) }}</p>
                        <p class="text-sm text-muted-foreground">{{ action.actions }} actions réelles réussies</p>
                    </CardContent>
                </Card>
            </div>

            <Card>
                <CardHeader><CardTitle class="text-base">Pricing : pire coût IA par mois et marge</CardTitle></CardHeader>
                <CardContent class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-right text-sm tabular-nums">
                        <thead class="text-muted-foreground">
                            <tr>
                                <th class="py-1 text-left">Palier</th>
                                <th class="px-2">Prix TTC</th>
                                <th class="px-2">Coût IA max</th>
                                <th class="pl-2">Marge HT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="tier in pricing" :key="tier.name" class="border-t">
                                <td class="py-1 text-left">{{ tier.name }}</td>
                                <td class="px-2">{{ eur(tier.price_eur) }}</td>
                                <td class="px-2">{{ eur(tier.max_cost_eur, 4) }}</td>
                                <td class="pl-2">
                                    {{ eur(tier.margin_eur) }}<span v-if="tier.margin_rate !== null"> ({{ tier.margin_rate }} %)</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <p class="mt-2 text-xs text-muted-foreground">
                        30 jours au quota maximal, TVA 21 %, frais de paiement 3 %, hébergement non compris. « — » : il faut au moins un appel réel
                        réussi d'entraînement et d'opener.
                    </p>
                </CardContent>
            </Card>

            <Card>
                <CardHeader><CardTitle class="text-base">Coût par jour, 30 derniers jours (USD)</CardTitle></CardHeader>
                <CardContent>
                    <p class="mb-2 text-xs text-muted-foreground">Maximum : {{ usd(maxCost) }}</p>
                    <div class="flex h-40 items-end gap-0.5 border-b" role="img" aria-label="Coût par jour. Le détail est dans le tableau suivant.">
                        <div v-for="d in days" :key="d.day" class="flex h-full flex-1 items-end" :title="`${date(d.day)} : ${usd(d.cost_usd)}`">
                            <div class="w-full rounded-t bg-primary" :style="{ height: height(d.cost_usd) }" />
                        </div>
                    </div>
                    <div class="mt-1 flex justify-between text-xs text-muted-foreground">
                        <span>{{ date(days[0].day) }}</span>
                        <span>{{ date(days[days.length - 1].day) }}</span>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader><CardTitle class="text-base">Totaux par jour</CardTitle></CardHeader>
                <CardContent class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-right text-sm tabular-nums">
                        <thead class="text-muted-foreground">
                            <tr>
                                <th class="py-1 text-left">Jour</th>
                                <th class="px-2">Appels</th>
                                <th class="px-2">Jetons entrée</th>
                                <th class="px-2">Jetons sortie</th>
                                <th class="px-2">Coût</th>
                                <th class="pl-2">Échecs</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="d in activeDays" :key="d.day" class="border-t">
                                <td class="py-1 text-left">{{ date(d.day) }}</td>
                                <td class="px-2">{{ d.calls }}</td>
                                <td class="px-2">{{ d.prompt_tokens }}</td>
                                <td class="px-2">{{ d.completion_tokens }}</td>
                                <td class="px-2">{{ usd(d.cost_usd) }}</td>
                                <td class="pl-2">{{ rate(d) }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-if="!activeDays.length" class="text-sm text-muted-foreground">Aucun appel pour le moment.</p>
                </CardContent>
            </Card>

            <Card>
                <CardHeader><CardTitle class="text-base">Totaux par utilisateur</CardTitle></CardHeader>
                <CardContent class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-right text-sm tabular-nums">
                        <thead class="text-muted-foreground">
                            <tr>
                                <th class="py-1 text-left">Pseudo</th>
                                <th class="px-2 text-left">Palier</th>
                                <th class="px-2">Appels</th>
                                <th class="px-2">Coût</th>
                                <th class="pl-2">Échecs</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="user in users" :key="user.id" class="border-t">
                                <td class="py-1 text-left">{{ user.name }}</td>
                                <td class="px-2 text-left">{{ user.tier ?? '—' }}</td>
                                <td class="px-2">{{ user.calls }}</td>
                                <td class="px-2">{{ usd(user.cost_usd) }}</td>
                                <td class="pl-2">{{ rate(user) }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-if="!users.length" class="text-sm text-muted-foreground">Aucun appel pour le moment.</p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
