# État de Julien, mis à jour le 2026-12-06

## Où j'en suis

La base du dépôt est sur `main` (PR #1 fusionnée). La configuration Docker est écrite et testée en local sur `feature/docker` (4 conteneurs, migrations, inscription réelle) ; le guide de déploiement est dans `deploy/README.md`. Rien n'est encore en production, et la revue n°2 a lieu le 15 décembre.

## Tickets ouverts

| Ticket | Sujet | Statut |
| --- | --- | --- |
| JU-002 | Docker Compose et déploiement VPS | en cours (prioritaire) |
| JU-003 | Migrations, modèles, seeders | ouvert |
| JU-004 | Onboarding DatingProfile + case 18 ans | ouvert |
| JU-005 | Policies + middleware admin | ouvert |
| JU-006 | F1 Rizz du jour | ouvert |
| JU-007 | F2 Mon évolution | ouvert |
| JU-008 | Landing et tarifs | ouvert |
| JU-009 | /legal, AiBadge, suppression de compte | ouvert |

## Prochaine action

1. Ouvrir la PR de `feature/docker`, puis suivre `deploy/README.md` sur le VPS (première installation, nginx de l'hôte, Certbot).
2. Se mettre d'accord avec Florentin sur l'interface d'`AiClient` et des modèles `AiCall`/`Setting`, puis démarrer JU-003.
