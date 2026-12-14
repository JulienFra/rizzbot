<script setup lang="ts">
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import LegalFooter from '@/components/LegalFooter.vue';
import MobileNav from '@/components/MobileNav.vue';
import type { BreadcrumbItemType } from '@/types';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

const props = withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppShell variant="sidebar">
        <AppSidebar />
        <AppContent variant="sidebar">
            <AppSidebarHeader :breadcrumbs="props.breadcrumbs" />
            <slot />
            <!-- Room for the phone bottom bar. -->
            <LegalFooter class="mb-16 mt-auto md:mb-0" />
        </AppContent>
        <MobileNav />
    </AppShell>
</template>
