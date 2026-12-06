---
id: D-001
titre: Laravel 12 + Vue 3 / Inertia (starter kit officiel), PostgreSQL 17, OpenRouter
statut: acceptée
proposée-par: julien
date: 2026-12-06
---
## Contexte

La consigne du projet 2 impose de changer de framework backend et frontend par rapport au projet 1, avec un backend en langage interprété. La stack doit être validée par le professeur avant de coder.

## Décision

- Backend : Laravel 12 (PHP 8.4), créé à partir du starter kit Vue officiel (`laravel/vue-starter-kit` v1.0.x), qui fournit l'authentification, Inertia et TypeScript.
- Frontend : Vue 3 + Inertia 2, TypeScript, Tailwind.
- Base de données : PostgreSQL 17. Tests : Pest. Lint : Pint, ESLint et Prettier.
- IA : OpenRouter appelé côté serveur uniquement, via `App\Services\Ai\AiClient`.
- Stack validée par le professeur (confirmé par Julien le 2026-12-06).

## Écarté

- Une SPA séparée (API + Vue CLI) : deux déploiements et une authentification par jetons à gérer, sans bénéfice pour ce projet.
- SQLite : pas assez proche de la production, et absent du PHP de Windows (`pdo_sqlite`).

## Conséquences

- L'authentification, la confirmation du mot de passe et la suppression de compte de base viennent du starter kit.
- Les tests locaux et la CI tournent sur PostgreSQL.
