<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>

<!-- Legal links shown on every page (O7). -->
<template>
    <footer class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 py-4 text-xs text-muted-foreground">
        <span>RizzBot · projet d'école</span>
        <Link :href="route('legal')" class="underline underline-offset-4 hover:text-foreground">Mentions légales</Link>
        <Link :href="`${route('legal')}#confidentialite`" class="underline underline-offset-4 hover:text-foreground">Confidentialité</Link>
        <Link :href="`${route('legal')}#ia`" class="underline underline-offset-4 hover:text-foreground">Transparence IA</Link>
    </footer>
</template>
