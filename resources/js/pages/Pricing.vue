<script setup lang="ts">
import PricingTable from '@/components/PricingTable.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { TierOffer } from '@/types';
import { Head } from '@inertiajs/vue3';

defineProps<{ tiers: TierOffer[] }>();
</script>

<template>
    <Head title="Tarifs" />

    <PublicLayout>
        <div class="mx-auto w-full max-w-3xl px-4 py-10">
            <h1 class="text-3xl font-semibold tracking-tight">Tarifs</h1>
            <p class="mb-8 mt-2 text-muted-foreground">Commence gratuitement. Premium sert à t'entraîner plus souvent, et sur ce que tu veux.</p>
            <PricingTable :tiers="tiers" />
        </div>
    </PublicLayout>
</template>
