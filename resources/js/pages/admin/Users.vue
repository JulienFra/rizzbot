<script setup lang="ts">
import { Card, CardContent } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps<{
    users: {
        data: { id: number; name: string; email: string; role: string; tier_id: number }[];
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    tiers: { id: number; name: string }[];
}>();

function changeTier(userId: number, event: Event) {
    const tier_id = Number((event.target as HTMLSelectElement).value);
    router.patch(route('admin.users.tier', userId), { tier_id }, { preserveScroll: true });
}
</script>

<template>
    <Head title="Utilisateurs" />

    <AppLayout :breadcrumbs="[{ title: 'Utilisateurs', href: '/admin/users' }]">
        <div class="flex max-w-3xl flex-col gap-4 p-4">
            <p class="text-sm text-muted-foreground">Démo, aucun paiement : le palier se change ici.</p>

            <Card>
                <CardContent class="divide-y pt-4">
                    <div v-for="user in users.data" :key="user.id" class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                        <div class="min-w-0">
                            <p class="font-medium">
                                {{ user.name }} <span class="text-muted-foreground">· {{ user.role }}</span>
                            </p>
                            <p class="truncate text-muted-foreground">{{ user.email }}</p>
                        </div>
                        <select
                            :value="user.tier_id"
                            :aria-label="`Palier de ${user.name}`"
                            class="h-9 rounded-md border border-input bg-background px-2 text-sm"
                            @change="changeTier(user.id, $event)"
                        >
                            <option v-for="tier in tiers" :key="tier.id" :value="tier.id">{{ tier.name }}</option>
                        </select>
                    </div>
                </CardContent>
            </Card>

            <div class="flex justify-between text-sm">
                <Link v-if="users.prev_page_url" :href="users.prev_page_url" class="underline">Précédent</Link>
                <Link v-if="users.next_page_url" :href="users.next_page_url" class="ml-auto underline">Suivant</Link>
            </div>
        </div>
    </AppLayout>
</template>
