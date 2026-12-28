<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

// The browser attributes below (required, pattern, maxlength) are only a comfort:
// every rule is enforced again on the server (RegisterRequest).
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    age_confirmed: false,
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AuthBase title="Créer un compte" description="Choisis ton pseudo et tes identifiants">
        <Head title="Inscription" />

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="name">Pseudo</Label>
                    <Input
                        id="name"
                        type="text"
                        required
                        autofocus
                        tabindex="1"
                        autocomplete="username"
                        minlength="3"
                        maxlength="20"
                        pattern="[A-Za-z0-9_\-]+"
                        aria-describedby="name-help"
                        v-model="form.name"
                        placeholder="ex. julien_42"
                    />
                    <p id="name-help" class="text-xs text-muted-foreground">
                        3 à 20 caractères : lettres sans accent, chiffres, - et _. Pas d'espace.
                    </p>
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email">Adresse e-mail</Label>
                    <Input
                        id="email"
                        type="email"
                        required
                        tabindex="2"
                        autocomplete="email"
                        maxlength="255"
                        v-model="form.email"
                        placeholder="email@exemple.com"
                    />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <Label for="password">Mot de passe</Label>
                    <Input
                        id="password"
                        type="password"
                        required
                        tabindex="3"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        v-model="form.password"
                        placeholder="8 caractères minimum"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <div class="grid gap-2">
                    <Label for="password_confirmation">Confirme le mot de passe</Label>
                    <Input
                        id="password_confirmation"
                        type="password"
                        required
                        tabindex="4"
                        autocomplete="new-password"
                        maxlength="72"
                        v-model="form.password_confirmation"
                        placeholder="Mot de passe"
                    />
                    <InputError :message="form.errors.password_confirmation" />
                </div>

                <div class="grid gap-2">
                    <label class="flex items-start gap-2 text-sm">
                        <input v-model="form.age_confirmed" type="checkbox" required tabindex="5" class="mt-1" />
                        J'ai 18 ans ou plus.
                    </label>
                    <InputError :message="form.errors.age_confirmed" />
                </div>

                <Button type="submit" class="mt-2 w-full" tabindex="6" :disabled="form.processing">
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                    Créer mon compte
                </Button>
            </div>

            <div class="text-center text-sm text-muted-foreground">
                Déjà un compte ?
                <TextLink :href="route('login')" class="underline underline-offset-4" :tabindex="7">Se connecter</TextLink>
            </div>
        </form>
    </AuthBase>
</template>
