<script setup lang="ts">
import AiBadge from '@/components/AiBadge.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    match: { id: number; nickname: string; platform: string };
    openers: { id: number; message: string; tone: string; angle: string; status: string }[];
    statuses: { value: string; label: string }[];
    demo: boolean;
}>();

const copied = ref<number | null>(null);

async function copy(id: number, message: string) {
    try {
        await navigator.clipboard.writeText(message);
        copied.value = id;
    } catch {
        // Clipboard refused: the text can still be selected by hand.
    }
}

const mark = (id: number, status: string) => router.patch(route('openers.update', id), { status }, { preserveScroll: true });

function remove() {
    if (window.confirm('Supprimer ce match et ses accroches ?')) router.delete(route('openers.destroy', props.match.id));
}
</script>

<template>
    <Head :title="`Accroches pour ${match.nickname}`" />

    <AppLayout
        :breadcrumbs="[
            { title: 'Opener', href: '/openers' },
            { title: match.nickname, href: `/openers/${match.id}` },
        ]"
    >
        <div class="flex max-w-2xl flex-col gap-4 p-4">
            <h1 class="text-lg font-semibold">{{ match.nickname }} · {{ match.platform }}</h1>
            <p v-if="demo" class="rounded-md border border-dashed px-3 py-2 text-sm">
                Mode démonstration : aucune IA n'est branchée, les trois accroches sont toujours les mêmes et ne tiennent pas compte du profil.
            </p>
            <p class="text-sm text-muted-foreground">Copie un message et envoie-le toi-même. RizzBot n’envoie rien à ta place.</p>

            <Card v-for="opener in openers" :key="opener.id">
                <CardContent class="flex flex-col items-start gap-3 pt-6">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-muted-foreground">
                        <span class="rounded bg-muted px-2 py-0.5 font-medium text-foreground">{{ opener.tone }}</span>
                        <span>{{ opener.angle }}</span>
                        <AiBadge />
                    </div>
                    <p>{{ opener.message }}</p>
                    <Button type="button" variant="outline" size="sm" @click="copy(opener.id, opener.message)">
                        {{ copied === opener.id ? 'Copié' : 'Copier' }}
                    </Button>
                    <p class="text-xs text-muted-foreground">Une fois envoyé, note ce qui s'est passé :</p>
                    <div class="flex flex-wrap items-center gap-2">
                        <Button
                            v-for="status in statuses"
                            :key="status.value"
                            type="button"
                            size="sm"
                            :variant="opener.status === status.value ? 'default' : 'ghost'"
                            :aria-pressed="opener.status === status.value"
                            @click="mark(opener.id, status.value)"
                        >
                            {{ status.label }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <div class="flex justify-between gap-2">
                <Link :href="route('openers.index')" class="text-sm underline underline-offset-4">Retour</Link>
                <Button type="button" variant="ghost" size="sm" class="text-destructive" @click="remove">Supprimer ce match</Button>
            </div>
        </div>
    </AppLayout>
</template>
