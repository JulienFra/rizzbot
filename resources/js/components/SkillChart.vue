<script setup lang="ts">
import { computed, ref } from 'vue';

// One skill, one line, always on the same 0-10 scale so that the charts compare.
const props = defineProps<{ name: string; points: { day: string; score: number }[]; days: string[] }>();

const x = (day: string) => (100 * props.days.indexOf(day)) / Math.max(1, props.days.length - 1);
const y = (score: number) => 100 - score * 10;

const visible = computed(() => props.points.filter((p) => props.days.includes(p.day)));
const line = computed(() => visible.value.map((p) => `${x(p.day)},${y(p.score)}`).join(' '));
// Every day gets a dot on a week; a month only marks its last one.
const dots = computed(() => (visible.value.length <= 7 ? visible.value : visible.value.slice(-1)));

const hovered = ref<{ day: string; score: number } | null>(null);

function track(event: PointerEvent) {
    const box = (event.currentTarget as HTMLElement).getBoundingClientRect();
    const at = (100 * (event.clientX - box.left)) / box.width;
    hovered.value = visible.value.reduce<typeof hovered.value>(
        (best, p) => (best === null || Math.abs(x(p.day) - at) < Math.abs(x(best.day) - at) ? p : best),
        null,
    );
}

const date = (day: string) => new Date(`${day}T12:00:00`).toLocaleDateString('fr-BE', { day: '2-digit', month: '2-digit' });
const number = (value: number) => value.toLocaleString('fr-BE');
</script>

<template>
    <div class="flex gap-2 text-xs tabular-nums text-muted-foreground">
        <div class="flex h-24 w-4 flex-col justify-between text-right leading-none" aria-hidden="true">
            <span>10</span><span>5</span><span>0</span>
        </div>
        <div class="min-w-0 flex-1">
            <div
                class="relative h-24 touch-pan-y"
                role="img"
                :aria-label="`Courbe : ${name}`"
                @pointermove="track"
                @pointerdown="track"
                @pointerleave="hovered = null"
            >
                <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="absolute inset-0 size-full overflow-visible" aria-hidden="true">
                    <line
                        v-for="g in [0, 50, 100]"
                        :key="g"
                        x1="0"
                        x2="100"
                        :y1="g"
                        :y2="g"
                        class="stroke-border"
                        vector-effect="non-scaling-stroke"
                    />
                    <polyline
                        :points="line"
                        fill="none"
                        class="stroke-primary"
                        stroke-width="2"
                        stroke-linejoin="round"
                        stroke-linecap="round"
                        vector-effect="non-scaling-stroke"
                    />
                    <line
                        v-if="hovered"
                        :x1="x(hovered.day)"
                        :x2="x(hovered.day)"
                        y1="0"
                        y2="100"
                        class="stroke-muted-foreground"
                        vector-effect="non-scaling-stroke"
                    />
                </svg>
                <span
                    v-for="p in hovered ? [...dots, hovered] : dots"
                    :key="`${p.day}-${p === hovered}`"
                    class="absolute size-2 -translate-x-1/2 -translate-y-1/2 rounded-full bg-primary ring-2 ring-card"
                    :style="{ left: `${x(p.day)}%`, top: `${y(p.score)}%` }"
                />
                <span
                    v-if="hovered"
                    class="pointer-events-none absolute -top-2 z-10 -translate-y-full whitespace-nowrap rounded-md border bg-popover px-2 py-1 text-popover-foreground shadow-sm"
                    :class="x(hovered.day) > 50 ? '-translate-x-full' : ''"
                    :style="{ left: `${x(hovered.day)}%` }"
                >
                    {{ date(hovered.day) }} : <strong>{{ number(hovered.score) }}/10</strong>
                </span>
            </div>
            <div class="mt-1.5 flex justify-between" aria-hidden="true">
                <span>{{ date(days[0]) }}</span>
                <span>{{ date(days[days.length - 1]) }}</span>
            </div>
        </div>
    </div>
</template>
