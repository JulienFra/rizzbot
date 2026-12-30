<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import LegalFooter from '@/components/LegalFooter.vue';
import { Button } from '@/components/ui/button';
import type { SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';

const user = usePage<SharedData>().props.auth.user;
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <header class="mx-auto flex w-full max-w-5xl items-center justify-between gap-2 px-4 py-4">
            <Link :href="route('home')" class="flex items-center gap-2 font-semibold">
                <AppLogoIcon class="size-8" />
                RizzBot
            </Link>
            <nav class="flex items-center gap-1" aria-label="Navigation principale">
                <Button as-child variant="ghost" size="sm"><Link :href="route('pricing')">Tarifs</Link></Button>
                <Button v-if="user" as-child size="sm"><Link :href="route('dashboard')">Mon espace</Link></Button>
                <Button v-else as-child variant="outline" size="sm"><Link :href="route('login')">Se connecter</Link></Button>
            </nav>
        </header>
        <main class="flex-1"><slot /></main>
        <LegalFooter />
    </div>
</template>
