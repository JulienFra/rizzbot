---
id: D-003
titre: Garde-fous de budget IA journalier (0,03 $) et cumulé (0,95 $) sous le plafond de 1 €
statut: proposée
proposée-par: julien
date: 2026-12-06
---
## Contexte

La clé OpenRouter du groupe est plafonnée à 1 € pour toute la durée du projet, développement et tests compris. La première version du cahier des charges prévoyait `AI_DAILY_BUDGET_USD=0.10`, soit ~2,80 $ sur les ~4 semaines restantes : le plafond pouvait être dépassé.

## Décision

- `AI_DAILY_BUDGET_USD=0.03` : au-delà de cette somme dépensée aujourd'hui (Europe/Brussels), `AiClient` refuse tout appel.
- `AI_TOTAL_BUDGET_USD=0.95` : au-delà de cette somme dépensée depuis le début (somme de `ai_calls.cost_usd`), `AiClient` refuse tout appel.
- Les deux cas lèvent l'erreur « crédit épuisé » (O5), journalisée.
- `AI_EUR_PER_USD=0.92` sert à afficher le crédit consommé en € sur `/admin/costs`.

## Écarté

- Un seul garde-fou journalier : il ne protège pas le total du projet.
- Pas de garde-fou, en comptant sur les quotas : une boucle ou un bug de quota viderait le crédit en une soirée.

## Conséquences

- À implémenter par Florentin dans `AiClient` (membre B).
- Les seuils seront ajustés avec les coûts observés (§8 du cahier des charges).
