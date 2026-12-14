<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem, type SharedData } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { BookOpen, ChartColumn, Folder, LayoutGrid, MessageCircleHeart, Settings2, Theater, Users } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

const isAdmin = usePage<SharedData>().props.auth.user.role === 'admin';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        url: '/dashboard',
        icon: LayoutGrid,
    },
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

const footerNavItems: NavItem[] = [
    {
        title: 'Github Repo',
        url: 'https://github.com/laravel/vue-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        url: 'https://laravel.com/docs/starter-kits',
        icon: BookOpen,
    },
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
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
