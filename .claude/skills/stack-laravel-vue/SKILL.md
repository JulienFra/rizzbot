---
name: stack-laravel-vue
description: Stack de RizzBot (Laravel 12 + Vue 3 + Inertia + TypeScript + Tailwind, PostgreSQL 17, OpenRouter, Pest, Docker sur VPS). À charger avant d'écrire ou de modifier du code : « ajoute un écran », « crée une page Vue », « écris une route », « ajoute une migration », « crée un modèle », « écris un seeder », « ajoute une Policy », « appelle le modèle », « lance les tests », « pourquoi ce test est rouge », « lance le lint », « le build casse », « déploie ».
---

# Stack RizzBot : Laravel 12 + Vue 3 / Inertia, PostgreSQL, OpenRouter, VPS Docker

Ce skill décrit la stack du projet et la façon dont le groupe veut qu'on y travaille. Lis-le en entier avant d'écrire du code.

## Avant de toucher au code

1. Lis `AGENTS.md`, `docs/CAHIER_DES_CHARGES.md` et les décisions de `docs/decisions/`. Le dépôt prime sur ce skill : s'ils se contredisent, signale-le.
2. Lis les versions réelles dans `composer.json` / `composer.lock` et `package.json` / `package-lock.json`. Ne les suppose pas.
3. Trouve un fichier voisin qui fait déjà ce que tu dois faire, et copie sa forme. Les pages d'auth et de réglages du starter kit (`resources/js/pages/auth`, `resources/js/pages/settings`, `app/Http/Controllers/Settings`) servent de modèle.

## La stack en une table

| Couche | Choix | Remarque |
| --- | --- | --- |
| Back | Laravel 12 (PHP 8.4) | créé avec `composer create-project laravel/vue-starter-kit` (v1.0.x) |
| Front | Vue 3 + Inertia 2, TypeScript, Tailwind 3, composants shadcn-vue (`resources/js/components/ui`) | routes nommées côté JS via Ziggy (`route('...')`) |
| Base | PostgreSQL 17 | conteneur `db`, aucun port exposé en production |
| Modèle de langage | OpenRouter (API compatible OpenAI) via `Http::` de Laravel, modèle dans `AI_MODEL` | clé seulement dans le `.env` du VPS, plafond de 1 € pour tout le projet ; garde-fous `AI_DAILY_BUDGET_USD` et `AI_TOTAL_BUDGET_USD` |
| Qualité | Pint, ESLint + Prettier, vue-tsc, Pest | CI GitHub Actions sur chaque PR |
| Production | VPS 82.25.58.90, `docker compose` (app php-fpm, web nginx sur 127.0.0.1:8081, db), nginx de l'hôte + Certbot | `deploy.yml` sur chaque push sur `main` |

## Nos règles (le cœur)

- **Où va chaque chose**
  - Validation : un `FormRequest` par action d'écriture (`app/Http/Requests/<Domaine>/<Action>Request.php`).
  - Règle métier (score total, niveau, série, quota) : un service dans `app/Services/`, jamais dans un contrôleur ni dans un composant Vue.
  - Appel au modèle : uniquement `App\Services\Ai\AiClient` (drivers `OpenRouterProvider` et `FakeAiProvider`). Prompts dans `resources/prompts/*.md`.
  - Droits : une Policy par modèle possédé par un utilisateur (`MatchProfile`, `Opener`, `TrainingAttempt`), avec `$this->authorize()` ou `Gate`. Pas d'accès par simple `find($id)`.
  - Statistiques (évolution, taux de réponse) : en SQL (query builder, `groupBy`), sans appel IA.
- **Les noms**
  - Classes en PascalCase anglais (`TrainingAttemptController`).
  - Routes en kebab-case français côté URL (`/entrainement`, `/openers`) et noms en anglais pointés (`training.store`).
  - Pages Vue : `resources/js/pages/<Domaine>/<Nom>.vue`. Composants : PascalCase.
  - Tests Pest : `tests/Feature/<Domaine>/<Sujet>Test.php`, avec des descriptions `it('...')` lisibles.
- **La taille** : 30 lignes au plus par méthode de contrôleur (sinon, extraire dans un service), 300 lignes au plus par composant Vue (sinon, découper en sous-composants).
- **La langue** : code et commentaires en anglais, textes affichés en français (tutoiement, ton de coach bienveillant).
- **Le style** : comme dans la documentation officielle de Laravel et le starter kit Vue. Préférer Eloquent et les conventions du framework à du code maison. `<script setup lang="ts">` partout.
- **Les erreurs**
  - Un échec IA lève une `AiException` typée (`timeout`, `provider_down`, `credit_exhausted`, `invalid_response`), convertie en un message français clair (tableau O5 du cahier des charges).
  - La saisie est conservée (formulaire Inertia et brouillon `localStorage` dans un try/catch).
  - L'`AiCall` est journalisé dans tous les cas. Un échec ne consomme pas de quota.
  - Jamais de stack trace (`APP_DEBUG=false` en production).
- **Ce qu'on ne fait pas**
  - Pas de `v-html` : du texte utilisateur ou IA pourrait injecter du HTML ou un script.
  - Pas d'appel réseau vers OpenRouter dans les tests : chaque appel coûte, et le crédit de 1 € couvre tout le projet.
  - Pas de soft delete sur les données utilisateur : la suppression de compte doit être réelle (RGPD, O7).

## Les vérifications, dans l'ordre

| # | Commande | Ce qu'elle attrape |
| --- | --- | --- |
| 1 | `./vendor/bin/pint --test` puis `npm run lint` et `npm run format:check` | style PHP, erreurs ESLint, formatage |
| 2 | `npx vue-tsc --noEmit` (pas encore bloquant, voir « Pièges ») | erreurs de types TS/Vue |
| 3 | `php artisan test` (Windows : `php -d extension=pdo_sqlite vendor/bin/pest`) | régressions, quotas, Policies, journal IA (avec `AI_DRIVER=fake`) |
| 4 | `npm run build` | build Vite cassé, import manquant |
| 5 | l'essai réel : l'écran en 375 px de large ; pour l'IA, un vrai appel en production avec son coût relevé sur `/admin/costs` | ce que les tests ne voient pas |

Avant de dire « fini », lance-les dans cet ordre et montre les sorties réelles. Dis ce que tu n'as pas vérifié.

## Pièges déjà payés

- **`could not find driver` (sqlite) au `composer create-project` ou à `php artisan test` sous Windows** : le PHP de Windows (winget) n'active pas `pdo_sqlite` par défaut, alors que `phpunit.xml` du starter kit utilise SQLite en mémoire. Lancer `php -d extension=pdo_sqlite vendor/bin/pest`, en attendant que la CI de Florentin passe les tests sur PostgreSQL. `php artisan test` ne transmet pas l'option `-d` (il relance PHP) : appeler Pest directement.
- **`pint --test` rouge sur du code qu'on n'a pas touché** : Pint plus récent que le code généré. Lancer `./vendor/bin/pint`, puis commiter séparément (« style: »).
- **`vue-tsc --noEmit` rouge dès l'installation** : le `tsconfig.json` du starter kit v1.0.x référence `vue/tsx` et `./resources/js/types` dans `types`, et `Welcome.vue`/`settings/Profile.vue` ont des erreurs de types. Ne pas bloquer une PR là-dessus. À corriger quand `Welcome.vue` sera remplacée par la landing (JU-008).
- **Une variable vaut « # commentaire… » dans le conteneur** : Docker Compose (`env_file`) prend un commentaire de fin de ligne comme valeur quand la valeur est vide. Jamais de commentaire après une valeur dans `.env` / `.env.example` : le mettre sur la ligne du dessus.
- **`./vendor/bin/phpunit` refuse de tourner** (« Please run ./vendor/bin/pest ») dès qu'un test est écrit en syntaxe Pest. Toujours lancer Pest, en local comme en CI.
- **Un test passe sous Windows mais échoue en CI (« Inertia page component file [...] does not exist »)** : Windows ignore la casse, Linux non ; Inertia cherchait `js/Pages` alors que le starter kit range les pages dans `js/pages`. `config/inertia.php` pointe maintenant sur `js/pages`. Pour reproduire un échec de CI lié à la casse, lancer les tests dans un conteneur Linux, sur une **copie** du projet (un dossier monté depuis Windows ignore aussi la casse).
- **Erreur 500 « Array to string conversion » quand on envoie `champ[]=x`** : une règle closure s'exécute même si `string` a échoué. Commencer les règles par `bail` et vérifier `is_string($value)` dans les closures. Tester avec un tableau dans les datasets.
- **Messages d'erreur affichés comme `validation.required`** : `APP_LOCALE=fr` sans fichier de traduction ni repli. Les messages sont dans `lang/fr/` et `APP_FALLBACK_LOCALE=en` (jamais `fr`).

## Quel fichier lire, et quand

| Tu dois… | Lis |
| --- | --- |
| comprendre une exigence | `docs/CAHIER_DES_CHARGES.md` |
| connaître un choix déjà fait | `docs/decisions/` |
| confier un lot à un sous-agent | `consignes/consigne-lot.md` |
