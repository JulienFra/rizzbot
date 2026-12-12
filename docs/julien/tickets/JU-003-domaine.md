---
id: JU-003
titre: Migrations, modèles, relations et seeders
statut: en revue
branche: feature/domaine
créé: 2026-12-06
mis-à-jour: 2026-12-12
---
## Contexte

Créer le domaine métier (O2) : DatingProfile, Skill, Scenario, TrainingAttempt, AttemptScore, MatchProfile, Opener, ainsi que Tier, le rôle et `age_confirmed_at` sur User, AiCall et Setting. Cahier des charges §4. Les modèles AiCall et Setting sont à aligner avec Florentin.

## Critères d'acceptation

- [x] Migrations avec contraintes : uniques, enums, `cascadeOnDelete` depuis User, `restrictOnDelete` sur Scenario
- [x] Modèles Eloquent avec relations et casts
- [x] Seeders : 3 comptes de démo, 5 Skills, 2 Tiers, ~20 Scenarios, 30 jours de tentatives (premium), MatchProfiles et Openers, AiCalls sur 14 jours
- [x] `php artisan migrate:fresh --seed` passe sur PostgreSQL
- [x] Le mot de passe des comptes de démo est documenté dans le README

## Journal du ticket

- 2026-12-06 : créé.
- 2026-12-12 : lot 1 fait sur `feature/domaine`. Ajouts par rapport au §4 :
  - `Scenario.match_gender` (femme, homme, neutre) pour le Rizz du jour selon `looking_for` ;
  - `DatingProfile.looking_for_consent_at`, car `looking_for` peut révéler l'orientation sexuelle (RGPD art. 9) ;
  - `Skill.weight` (respect compte double) et `ScoreCalculator` (total calculé dans le code) ;
  - purge planifiée : MatchProfile à 30 jours, AiCall à 12 mois ;
  - mot de passe de démo lu dans `config('app.demo_password')` (un `env()` dans le seeder vaut `null` une fois la config en cache).
