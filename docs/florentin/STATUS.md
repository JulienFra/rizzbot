# État de Florentin, mis à jour le 2026-12-14

## Où j'en suis

Le socle IA (`AiClient`, journal, quotas, budget, 4 erreurs), le tableau de bord des coûts, le simulateur de pannes et `deploy.yml` sont sur la branche `Florentin28`. Rien n'est fusionné ni déployé, et aucun vrai appel à OpenRouter n'a été fait.

## Tickets ouverts

| Ticket | Sujet | Statut |
| --- | --- | --- |
| FL-001 | AiClient, admin coûts et pannes, déploiement | en revue |

## Prochaine action

1. Faire relire et fusionner `Florentin28` par Julien.
2. Sur le VPS : `AI_DRIVER=openrouter`, `OPENROUTER_API_KEY`, `AI_MODEL` ; secrets GitHub `VPS_HOST`, `VPS_USER`, `VPS_SSH_KEY` (propriétaire du dépôt).
3. F3 Opener et statistiques.

## Pour Julien

- F1 : appeler `AiClient::call($user, new AiRequest(...))`, mettre `throttle:ai` sur la route, afficher `errors.ai` et `<AiBadge />`.
- J'ai créé `AiBadge.vue` et le middleware `admin` (prévus dans JU-009 et JU-005).
