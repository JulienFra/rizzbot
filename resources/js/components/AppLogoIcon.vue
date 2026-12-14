<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

interface Props {
    className?: HTMLAttributes['class'];
}

defineProps<Props>();
</script>

<!-- RizzBot mark: a speech bubble with a heart. -->
<template>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" :class="className" v-bind="$attrs" aria-hidden="true">
        <path
            fill="currentColor"
            fill-rule="evenodd"
            d="M4 2h16a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-8l-6 4v-4H4a3 3 0 0 1-3-3V5a3 3 0 0 1 3-3Zm8 12.6 3.8-3.7a2.55 2.55 0 0 0-3.6-3.6l-.2.2-.2-.2a2.55 2.55 0 0 0-3.6 3.6l3.8 3.7Z"
        />
    </svg>
</template>
