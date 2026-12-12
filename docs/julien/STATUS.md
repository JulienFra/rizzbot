# État de Julien, mis à jour le 2026-12-12

## Où j'en suis

RizzBot est en production sur https://rizzbot.82-25-58-90.sslip.io (starter kit, HTTPS, Docker sur le VPS, déploiement manuel en attendant le `deploy.yml` de Florentin). Le domaine métier n'existe pas encore. La revue n°2 a lieu le 15 décembre.

## Tickets ouverts

| Ticket | Sujet | Statut |
| --- | --- | --- |
| JU-003 | Migrations, modèles, seeders | ouvert (prochain) |
| JU-004 | Onboarding DatingProfile + case 18 ans | ouvert |
| JU-005 | Policies + middleware admin | ouvert |
| JU-006 | F1 Rizz du jour | ouvert |
| JU-007 | F2 Mon évolution | ouvert |
| JU-008 | Landing et tarifs | ouvert |
| JU-009 | /legal, AiBadge, suppression de compte | en cours (`feature/legal`) |

## Prochaine action

1. Fusionner la PR `feature/legal`, déployer, renseigner `LEGAL_CONTACT_EMAIL` sur le VPS (issue #7).
2. Déposer dans Teams avant le mardi 15/12 à 18 h : le lien GitHub de `docs/fiche-legale.md` et https://rizzbot.82-25-58-90.sslip.io/legal.
3. Se mettre d'accord avec Florentin sur `AiCall`/`Setting`/`AiClient` ; lui signaler les issues légales #9, #10, #11, #15.
4. Démarrer JU-003 sur `feature/domaine` (§4 du cahier des charges).
