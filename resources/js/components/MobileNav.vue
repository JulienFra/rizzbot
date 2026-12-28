<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ChartColumn, Dumbbell, House, MessageCircleHeart, UserRound } from 'lucide-vue-next';

// Bottom bar on phones (§5, O3). Administration stays in the side menu.
const items = [
    { title: 'Accueil', url: '/dashboard', icon: House },
    { title: 'Rizz', url: '/entrainement', icon: Dumbbell },
    { title: 'Opener', url: '/openers', icon: MessageCircleHeart },
    { title: 'Stats', url: '/openers/stats', icon: ChartColumn },
    { title: 'Compte', url: '/settings/profile', icon: UserRound },
];

const page = usePage();

// The most specific matching entry wins: /openers/stats is "Stats", not "Opener".
function isActive(url: string) {
    const path = page.url.split('?')[0];
    const best = items.filter((item) => path === item.url || path.startsWith(`${item.url}/`)).sort((a, b) => b.url.length - a.url.length)[0];

    return best?.url === url;
}
</script>

<template>
    <nav aria-label="Navigation principale" class="fixed inset-x-0 bottom-0 z-40 border-t bg-background pb-[env(safe-area-inset-bottom)] md:hidden">
        <ul class="grid grid-cols-5">
            <li v-for="item in items" :key="item.url">
                <Link
                    :href="item.url"
                    :aria-current="isActive(item.url) ? 'page' : undefined"
                    class="flex h-14 flex-col items-center justify-center gap-1 text-xs"
                    :class="isActive(item.url) ? 'font-semibold text-foreground' : 'text-muted-foreground'"
                >
                    <component :is="item.icon" class="size-5" aria-hidden="true" />
                    {{ item.title }}
                </Link>
            </li>
        </ul>
    </nav>
</template>
