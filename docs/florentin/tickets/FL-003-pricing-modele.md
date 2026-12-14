---
id: FL-003
titre: Tests sur PostgreSQL, pricing et choix du modèle
statut: en cours
branche: Florentin28
créé: 2026-12-14
mis-à-jour: 2026-12-14
---
## Contexte

§3.4, §6.1 et §8 du cahier des charges.

## Critères d'acceptation

- [x] La CI lance les tests sur PostgreSQL 17
- [x] `/admin/costs` calcule le coût maximal par palier et la marge (test)
- [x] `ai:eval` compare des modèles sur 5 cas de référence (test avec le modèle fictif)
- [ ] 2 ou 3 vrais modèles comparés, choix justifié
- [ ] Pricing relu avec les vrais coûts

## Journal du ticket

- 2026-12-14 : créé et développé avec Claude Code.
