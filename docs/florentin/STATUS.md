# État de Florentin, mis à jour le 2026-12-14

## Où j'en suis

Sur la branche `Florentin28` (PR 19), rien n'est fusionné ni déployé :

- socle IA (`AiClient`, journal, quotas, budget, 4 erreurs), coûts, simulateur de pannes, `deploy.yml` ;
- page légale et fiche à jour ;
- F3 Opener : saisie du match, 3 accroches, suivi des réponses, statistiques en SQL ;
- admin : utilisateurs et paliers, scénarios, calcul du pricing ;
- tests GitHub sur PostgreSQL, commande `ai:eval` pour comparer les modèles.

Vérifié avec le modèle fictif seulement : aucun vrai appel à OpenRouter n'a été fait.

## Tickets ouverts

| Ticket | Sujet | Statut |
| --- | --- | --- |
| FL-001 | AiClient, admin coûts et pannes, déploiement | en revue |
| FL-002 | F3 Opener, statistiques, admin utilisateurs et scénarios | en revue |
| FL-003 | PostgreSQL en CI, pricing, choix du modèle | en cours |

## Prochaine action

1. Faire relire et fusionner `Florentin28` par Julien.
2. Sur le VPS : `AI_DRIVER=openrouter`, `OPENROUTER_API_KEY`, `AI_MODEL` ; secrets GitHub `VPS_HOST`, `VPS_USER`, `VPS_SSH_KEY` (propriétaire du dépôt).
3. Lancer `ai:eval` sur 2 ou 3 modèles avec la vraie clé, puis choisir et justifier.

## Pour Julien

- Ton STATUS du 12/12 dit que tu reprends `AiClient`, le journal et l’admin : ils sont faits sur `Florentin28` (PR 19). Ne les refais pas.
- F1 : appeler `AiClient::call($user, new AiRequest(...))`, mettre `throttle:ai` sur la route, afficher `errors.ai` et `<AiBadge />`.
- J'ai créé `AiBadge.vue`, le middleware `admin` et les Policies `MatchProfile` et `Opener` (prévus dans JU-005 et JU-009). Il reste la Policy `TrainingAttempt`.
- L'Opener marche sans `DatingProfile` ; il l'utilise dès que ton onboarding le crée.
