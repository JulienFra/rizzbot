<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { onBeforeUnmount, onMounted, ref } from 'vue';

// Animated examples of both features, written by hand. They play once when they come
// into view, then on demand: nothing moves on its own for long.
const ANSWER = 'Tonkotsu, sans négociation. Si tu dis miso, je veux au moins ton adresse pour vérifier.';
const SCORES = [
    { name: 'Humour', score: 8 },
    { name: 'Originalité', score: 7 },
    { name: 'Personnalisation', score: 8 },
    { name: 'Confiance', score: 8 },
    { name: 'Respect', score: 9 },
];
const OPENERS = [
    { tone: 'Drôle', text: 'Grimpeuse du dimanche : ça veut dire que le samedi, tu tombes ?' },
    { tone: 'Curieux', text: 'Ta voie préférée, elle se termine au sommet ou au café ?' },
    { tone: 'Direct', text: 'Je connais un flat white qui mérite ton avis. Partante ?' },
];
const LAST = 5;

const root = ref<HTMLElement>();
const typed = ref(ANSWER.length);
const step = ref(LAST);
let timer: ReturnType<typeof setTimeout> | undefined;
let observer: IntersectionObserver | undefined;

function advance() {
    if (typed.value < ANSWER.length) {
        typed.value++;
        timer = setTimeout(advance, 28);
    } else if (step.value < LAST) {
        step.value++;
        timer = setTimeout(advance, 600);
    }
}

function play() {
    clearTimeout(timer);
    typed.value = 0;
    step.value = 0;
    timer = setTimeout(advance, 400);
}

onMounted(() => {
    // Without animation, the finished example is shown.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    observer = new IntersectionObserver(
        ([entry]) => {
            if (!entry.isIntersecting) return;
            observer?.disconnect();
            play();
        },
        { threshold: 0.3 },
    );
    observer.observe(root.value!);
});

onBeforeUnmount(() => {
    clearTimeout(timer);
    observer?.disconnect();
});
</script>

<template>
    <div ref="root">
        <div class="grid gap-4 md:grid-cols-2">
            <figure class="flex flex-col gap-3 rounded-xl border p-5 text-sm">
                <figcaption class="font-semibold">Rizz du jour</figcaption>
                <p class="max-w-[85%] rounded-2xl rounded-bl-sm bg-muted px-3 py-2">Salut ! Alors, team tonkotsu ou team miso ?</p>
                <p class="ml-auto min-h-[3.75rem] max-w-[85%] rounded-2xl rounded-br-sm bg-primary px-3 py-2 text-primary-foreground">
                    <span class="sr-only">{{ ANSWER }}</span>
                    <span aria-hidden="true">{{ ANSWER.slice(0, typed) }}</span>
                </p>
                <div class="flex flex-col gap-2 transition-opacity duration-500" :class="step >= 1 ? 'opacity-100' : 'opacity-0'">
                    <div v-for="s in SCORES" :key="s.name">
                        <div class="flex justify-between text-xs">
                            <span>{{ s.name }}</span
                            ><span class="tabular-nums">{{ s.score }}/10</span>
                        </div>
                        <div class="mt-1 h-1.5 rounded bg-muted" aria-hidden="true">
                            <div
                                class="h-1.5 rounded bg-primary transition-[width] duration-700"
                                :style="{ width: step >= 1 ? `${s.score * 10}%` : '0%' }"
                            />
                        </div>
                    </div>
                </div>
            </figure>

            <figure class="flex flex-col gap-3 rounded-xl border p-5 text-sm">
                <figcaption class="font-semibold">Opener</figcaption>
                <p class="rounded-lg bg-muted px-3 py-2">Manon, sur Hinge : « Grimpeuse du dimanche, addict au flat white. »</p>
                <p
                    v-for="(o, i) in OPENERS"
                    :key="o.tone"
                    class="rounded-lg border px-3 py-2 transition-all duration-500"
                    :class="step >= i + 2 ? 'opacity-100' : 'translate-y-2 opacity-0'"
                >
                    <span class="block text-xs text-muted-foreground">{{ o.tone }}</span>
                    {{ o.text }}
                </p>
            </figure>
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            <p class="text-xs text-muted-foreground">Exemples écrits par nous, avec des personnes fictives.</p>
            <Button variant="outline" size="sm" @click="play">Rejouer</Button>
        </div>
    </div>
</template>
