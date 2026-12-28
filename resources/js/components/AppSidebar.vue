<script setup lang="ts">
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem, type SharedData } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { ChartColumn, Dumbbell, LayoutGrid, MessageCircleHeart, Settings2, Theater, TrendingUp, Users } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

const isAdmin = usePage<SharedData>().props.auth.user.role === 'admin';

const mainNavItems: NavItem[] = [
    {
        title: 'Accueil',
        url: '/dashboard',
        icon: LayoutGrid,
    },
    { title: 'Rizz du jour', url: '/entrainement', icon: Dumbbell },
    { title: 'Mon évolution', url: '/evolution', icon: TrendingUp },
    { title: 'Opener', url: '/openers', icon: MessageCircleHeart },
    ...(isAdmin
        ? [
              { title: 'Coûts IA', url: '/admin/costs', icon: ChartColumn },
              { title: 'Réglages IA', url: '/admin/settings', icon: Settings2 },
              { title: 'Utilisateurs', url: '/admin/users', icon: Users },
              { title: 'Scénarios', url: '/admin/scenarios', icon: Theater },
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
