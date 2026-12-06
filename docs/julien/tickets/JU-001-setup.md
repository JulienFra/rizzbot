---
id: JU-001
titre: Dépôt, kit agents, cahier des charges et décisions
statut: terminé
branche: feature/setup
créé: 2026-12-06
mis-à-jour: 2026-12-06
---
## Contexte

Poser la base commune du binôme : projet Laravel 12 + starter kit Vue, kit agents (`AGENTS.md`, skills, consignes), cahier des charges versionné et décisions D-001 à D-003. Cahier des charges §3, §13.

## Critères d'acceptation

- [x] Le projet Laravel 12 + starter kit Vue est commité sur `main` (commit initial)
- [x] `AGENTS.md` liste Julien et Florentin, les règles du §13 et les commandes
- [x] Le skill `stack-laravel-vue` est rempli et copié dans `.claude/skills/`
- [x] `docs/CAHIER_DES_CHARGES.md` est versionné, avec le budget corrigé
- [x] D-001, D-002 et D-003 existent dans `docs/decisions/`
- [x] `.env.example` contient toutes les variables du §13, sans secret
- [x] `pint --test`, `npm run lint`, `npm run build` et Pest (27 tests) passent
- [x] Le dépôt GitHub existe, Florentin y est collaborateur, la PR est ouverte

## Journal du ticket

- 2026-12-06 : créé.
- 2026-12-06 : vérifications vertes (Pint, ESLint, Prettier, build, Pest 27/27). Reste : dépôt GitHub et PR.
- 2026-12-06 : dépôt public JulienFra/rizzbot créé, Florentin28 invité, PR #1 (CI verte) fusionnée par Julien sans relecture.
