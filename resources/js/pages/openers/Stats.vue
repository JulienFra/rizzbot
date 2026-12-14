<script setup lang="ts">
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

interface Row {
    label: string;
    sent: number;
    replied: number;
    rate: number | null;
}

const props = defineProps<{ tones: Row[]; platforms: Row[] }>();

const groups = computed(() => [
    { title: 'Par ton', rows: props.tones },
    { title: 'Par application', rows: props.platforms },
]);
</script>

<template>
    <Head title="Statistiques des accroches" />

    <AppLayout
        :breadcrumbs="[
            { title: 'Opener', href: '/openers' },
            { title: 'Statistiques', href: '/openers/stats' },
        ]"
    >
        <div class="flex max-w-2xl flex-col gap-4 p-4">
            <p class="text-sm text-muted-foreground">Sur tes accroches envoyées des 30 derniers jours, la part qui a reçu une réponse.</p>

            <Card v-for="group in groups" :key="group.title">
                <CardHeader
                    ><CardTitle class="text-base">{{ group.title }}</CardTitle></CardHeader
                >
                <CardContent class="flex flex-col gap-3">
                    <div v-for="row in group.rows" :key="row.label" class="text-sm">
                        <div class="flex justify-between gap-2">
                            <span>{{ row.label }}</span>
                            <span class="tabular-nums text-muted-foreground">
                                {{ row.rate === null ? 'aucun envoi' : `${row.rate} % (${row.replied}/${row.sent})` }}
                            </span>
                        </div>
                        <div class="mt-1 h-2 rounded bg-muted" aria-hidden="true">
                            <div class="h-2 rounded bg-primary" :style="{ width: `${row.rate ?? 0}%` }" />
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
