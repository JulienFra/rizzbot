<script setup lang="ts">
import type { SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { Dumbbell, House, MessageCircleHeart, Target, TrendingUp, UserRound } from 'lucide-vue-next';

const page = usePage<SharedData>();

// Bottom bar on phones (§5, O3). Administration stays in the side menu.
const items = [
    { title: 'Accueil', href: '/dashboard', icon: House },
    { title: 'Rizz', href: '/entrainement', icon: Dumbbell },
    ...(page.props.premium ? [{ title: 'Améliorer', href: '/ameliorer', icon: Target }] : []),
    { title: 'Opener', href: '/openers', icon: MessageCircleHeart },
    { title: 'Évolution', href: '/evolution', icon: TrendingUp },
    { title: 'Compte', href: '/settings/profile', icon: UserRound },
];

// The most specific matching entry wins.
function isActive(url: string) {
    const path = page.url.split('?')[0];
    const best = items.filter((item) => path === item.href || path.startsWith(`${item.href}/`)).sort((a, b) => b.href.length - a.href.length)[0];

    return best?.href === url;
}
</script>

<template>
    <nav aria-label="Navigation principale" class="fixed inset-x-0 bottom-0 z-40 border-t bg-background pb-[env(safe-area-inset-bottom)] md:hidden">
        <ul class="grid" :class="items.length === 6 ? 'grid-cols-6' : 'grid-cols-5'">
            <li v-for="item in items" :key="item.href">
                <Link
                    :href="item.href"
                    :aria-current="isActive(item.href) ? 'page' : undefined"
                    class="flex h-14 flex-col items-center justify-center gap-1 text-xs"
                    :class="isActive(item.href) ? 'font-semibold text-foreground' : 'text-muted-foreground'"
                >
                    <component :is="item.icon" class="size-5" aria-hidden="true" />
                    {{ item.title }}
                </Link>
            </li>
        </ul>
    </nav>
</template>
