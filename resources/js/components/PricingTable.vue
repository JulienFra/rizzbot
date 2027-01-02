<script setup lang="ts">
import { Button } from '@/components/ui/button';
import type { SharedData, TierOffer } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { Check } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps<{ tiers: TierOffer[] }>();

const user = usePage<SharedData>().props.auth.user;
const asked = ref(false);

const price = (value: number) => (value === 0 ? '0 €' : value.toLocaleString('fr-BE', { style: 'currency', currency: 'EUR' }));
const plural = (n: number, one: string, many: string) => `${n} ${n > 1 ? many : one}`;
</script>

<template>
    <div>
        <div class="grid gap-4 md:grid-cols-2">
            <section v-for="t in tiers" :key="t.slug" class="flex flex-col gap-4 rounded-xl border p-6" :class="t.price ? 'border-primary' : ''">
                <h3 class="font-semibold">{{ t.name }}</h3>
                <p>
                    <span class="text-3xl font-semibold tabular-nums">{{ price(t.price) }}</span> <span class="text-muted-foreground">par mois</span>
                </p>
                <ul class="flex flex-col gap-2 text-sm">
                    <li class="flex gap-2">
                        <Check class="mt-0.5 size-4 shrink-0" aria-hidden="true" />{{ plural(t.training, 'Rizz noté', 'Rizz notés') }} par jour
                    </li>
                    <li class="flex gap-2">
                        <Check class="mt-0.5 size-4 shrink-0" aria-hidden="true" />{{ plural(t.opener, 'Opener', 'Openers') }} par jour, 3 messages à
                        chaque fois
                    </li>
                    <template v-if="t.slug === 'premium'">
                        <li class="flex gap-2 font-medium">
                            <Check class="mt-0.5 size-4 shrink-0" aria-hidden="true" />Un onglet « S'améliorer » : tu choisis la compétence à
                            travailler
                        </li>
                        <li class="flex gap-2 font-medium">
                            <Check class="mt-0.5 size-4 shrink-0" aria-hidden="true" />Tu choisis le ton de tes messages
                        </li>
                    </template>
                    <li class="flex gap-2"><Check class="mt-0.5 size-4 shrink-0" aria-hidden="true" />Tes courbes et tout ton historique</li>
                </ul>
                <div class="mt-auto">
                    <Button v-if="!user" as-child :variant="t.price ? 'outline' : 'default'" class="w-full">
                        <Link :href="route('register')">Commencer gratuitement</Link>
                    </Button>
                    <Button v-else-if="t.price" class="w-full" @click="asked = true">Passer {{ t.name }}</Button>
                    <p v-if="user && t.price && asked" class="mt-3 text-sm" role="status">
                        Contacte l'administrateur (démo) : il change ton palier, et tu ne paies rien.
                    </p>
                </div>
            </section>
        </div>
        <p class="mt-4 text-sm text-muted-foreground">
            Démo, aucun paiement. RizzBot est un projet d'école : le prix Premium est fictif, et seul un administrateur peut activer ce palier.
        </p>
    </div>
</template>
