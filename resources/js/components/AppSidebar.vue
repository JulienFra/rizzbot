<script setup lang="ts">
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem, type SharedData } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { ChartColumn, Dumbbell, LayoutGrid, MessageCircleHeart, ScrollText, Settings2, Target, Theater, TrendingUp, Users } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

const { auth, premium } = usePage<SharedData>().props;
const isAdmin = auth.user.role === 'admin';

const mainNavItems: NavItem[] = [
    {
        title: 'Accueil',
        href: '/dashboard',
        icon: LayoutGrid,
    },
    { title: 'Rizz du jour', href: '/entrainement', icon: Dumbbell },
    ...(premium ? [{ title: "S'améliorer", href: '/ameliorer', icon: Target }] : []),
    { title: 'Mon évolution', href: '/evolution', icon: TrendingUp },
    { title: 'Opener', href: '/openers', icon: MessageCircleHeart },
    ...(isAdmin
        ? [
              { title: 'Coûts IA', href: '/admin/costs', icon: ChartColumn },
              { title: 'Journal IA', href: '/admin/calls', icon: ScrollText },
              { title: 'Réglages IA', href: '/admin/settings', icon: Settings2 },
              { title: 'Utilisateurs', href: '/admin/users', icon: Users },
              { title: 'Scénarios', href: '/admin/scenarios', icon: Theater },
          ]
        : []),
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <a :href="route('dashboard')">
                            <AppLogo />
                        </a>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
