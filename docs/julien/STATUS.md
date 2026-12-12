# État de Julien, mis à jour le 2026-12-12

## Où j'en suis

RizzBot est en production sur https://rizzbot.82-25-58-90.sslip.io (starter kit, HTTPS, Docker sur le VPS, déploiement manuel en attendant le `deploy.yml` de Florentin). Le domaine métier n'existe pas encore. La revue n°2 a lieu le 15 décembre.

## Tickets ouverts

| Ticket | Sujet | Statut |
| --- | --- | --- |
| JU-003 | Migrations, modèles, seeders | en revue (`feature/domaine`) |
| JU-004 | Onboarding DatingProfile + case 18 ans | ouvert |
| JU-005 | Policies + middleware admin | ouvert |
| JU-006 | F1 Rizz du jour | ouvert |
| JU-007 | F2 Mon évolution | ouvert |
| JU-008 | Landing et tarifs | ouvert |
| JU-009 | /legal, AiBadge, suppression de compte | en cours (page en ligne, AiBadge avec F1) |

## Prochaine action

Plan validé le 2026-12-12 pour la revue du 15 : Julien reprend aussi `AiClient`, le journal `AiCall` et l'admin (à confirmer avec Florentin, qui prend autre chose).

1. Fusionner `feature/domaine` (lot 1), déployer, lancer `ReferenceDataSeeder` en production (et `DemoSeeder` avec `DEMO_PASSWORD`).
2. Lot 2 : `AiClient` (OpenRouter + Fake), journal `AiCall`, budget, 4 erreurs O5.
3. Lot 3 : onboarding (case 18 ans, `looking_for` + consentement) ; mettre à jour la fiche légale (donnée sensible).
4. Lot 4 : Rizz du jour. Lot 5 : admin (simulateur, journal, coûts par jour et par utilisateur).
5. Remise Teams du devoir légal avant le 15/12 à 18 h ; renseigner `LEGAL_CONTACT_EMAIL` (#7).
