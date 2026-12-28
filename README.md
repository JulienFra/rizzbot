# RizzBot

Coach de séduction par message : un entraînement quotidien noté par l'IA (« Rizz du jour ») et un générateur de premiers messages (« Opener »). Projet 2, Projet d'intégration de développement (5IDEV).

- **Binôme** : Julien (`JulienFra`) et Florentin (`Florentin28`)
- **Production** : https://rizzbot.82-25-58-90.sslip.io
- **Référence** : [`docs/CAHIER_DES_CHARGES.md`](docs/CAHIER_DES_CHARGES.md) · décisions : [`docs/decisions/`](docs/decisions/)

## Stack

Laravel 12 (PHP 8.4) · Vue 3 + Inertia + TypeScript + Tailwind (starter kit Vue officiel) · PostgreSQL 17 · OpenRouter · Pest · Docker Compose sur VPS.

## Installation locale

Prérequis : PHP 8.4 avec `pdo_pgsql`, Composer, Node 22+ et PostgreSQL 17 (local ou Docker).

```bash
composer install
npm ci
cp .env.example .env          # renseigner DB_PASSWORD ; garder AI_DRIVER=fake
php artisan key:generate
php artisan migrate --seed
composer run dev              # http://localhost:8000
```

## Vérifications (à lancer avant chaque PR)

```bash
./vendor/bin/pint --test
npm run lint
npx vue-tsc --noEmit
npm run build
php artisan test              # Windows : php -d extension=pdo_sqlite vendor/bin/pest
```

Les tests utilisent toujours `AI_DRIVER=fake` : aucun appel à OpenRouter. Sur GitHub, ils tournent sur PostgreSQL 17, comme en production.

## Comptes de démo

Créés par `php artisan migrate --seed` (`DemoSeeder`) :

| Compte | Rôle et palier | Particularité |
| --- | --- | --- |
| `admin@rizzbot.test` | admin, Premium | accès à `/admin` |
| `free@rizzbot.test` | utilisateur, Free | 6 jours d'entraînement, cherche des hommes |
| `premium@rizzbot.test` | utilisateur, Premium | 30 jours d'entraînement (courbe d'évolution), cherche des femmes |

- **En local**, le mot de passe est `password` (si `DEMO_PASSWORD` est vide).
- **En production**, le mot de passe est celui de `DEMO_PASSWORD` dans le `.env` du VPS. Il n'est pas écrit dans le dépôt, qui est public : il est communiqué au professeur pour la revue. Sans `DEMO_PASSWORD`, le seeder refuse de créer les comptes.
- Les données de référence (2 paliers, 5 compétences, 20 scénarios) viennent de `ReferenceDataSeeder`, qu'on peut relancer sans risque.

## L'IA

Tous les appels passent par `App\Services\Ai\AiClient` (journal, quotas, budget, erreurs). En local, `AI_DRIVER=fake` suffit. En production, le `.env` du VPS contient `AI_DRIVER=openrouter`, `OPENROUTER_API_KEY` et `AI_MODEL`.

| Page (admin) | Contenu |
| --- | --- |
| `/admin/costs` | coûts par jour et par utilisateur, coût moyen, crédit consommé, pricing |
| `/admin/calls` | journal : un appel par ligne, filtres par personne, fonction et résultat |
| `/admin/settings` | simulateur des 4 pannes et message de test |
| `/admin/users` | changement de palier (pas de paiement réel) |
| `/admin/scenarios` | scénarios d'entraînement |

### Comparer des modèles

```bash
php artisan ai:eval fournisseur/modele-a fournisseur/modele-b
```

La commande passe les cas de [`resources/eval/`](resources/eval/) (5 accroches, 5 réponses à noter) et écrit un rapport dans `storage/app/ai-eval/` (réussite, coût, latence, textes). Avec `AI_DRIVER=openrouter`, chaque modèle coûte au moins 10 appels sur le crédit du projet, dans la limite du budget journalier.

## Lancer avec Docker (comme en production)

```bash
cp .env.example .env     # DB_HOST=db, DB_PASSWORD=... ; APP_KEY via php artisan key:generate --show
docker compose up -d --build
docker compose exec -T app php artisan migrate --force
# http://127.0.0.1:8081
```

## Déploiement

Guide complet (première installation sur le VPS, nginx de l'hôte, Certbot, dépannage) : [`deploy/README.md`](deploy/README.md).

GitHub Flow : une branche `feature/<nom>` par fonctionnalité, une PR relue par l'autre membre, puis un merge sur `main`, qui déploie automatiquement sur le VPS (`deploy.yml`, si les secrets `VPS_HOST`, `VPS_USER` et `VPS_SSH_KEY` sont renseignés sur GitHub). Le `.env` de production n'existe que sur le VPS.

## Travailler avec un agent

Le dépôt suit le kit « programmer en groupe avec des agents » : `AGENTS.md` (règles lues à chaque session), `.agents/skills/` (copiés dans `.claude/skills/`), `consignes/` et `docs/<prénom>/` (état, tickets, journal de chaque membre).
