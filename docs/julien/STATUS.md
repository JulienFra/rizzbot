# État de Julien, mis à jour le 2026-12-06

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
| JU-009 | /legal, AiBadge, suppression de compte | ouvert |
| JU-010 | Vrai mailer (réactiver « mot de passe oublié ») | ouvert |

## Prochaine action

1. Fusionner la PR #3 (fix `.env.example`).
2. Se mettre d'accord avec Florentin sur les modèles `AiCall`/`Setting` et l'interface d'`AiClient` (JU-003 et JU-006 en dépendent).
3. Démarrer JU-003 sur `feature/domaine` (§4 du cahier des charges).
