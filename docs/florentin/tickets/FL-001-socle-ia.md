---
id: FL-001
titre: Socle IA, coûts, simulateur de pannes et déploiement automatique
statut: en revue
branche: Florentin28
créé: 2026-12-14
mis-à-jour: 2026-12-14
---
## Contexte

O4 et O5 (§5 du cahier des charges), CI/CD (§3.4), issues #9 et #11.

## Critères d'acceptation

- [x] Chaque appel est journalisé, succès et échec, sans le texte (test)
- [x] Quota et budgets appliqués, un échec ne consomme pas de quota (test)
- [x] Les 4 pannes sont simulables et affichent un message clair (test)
- [x] `/admin/costs` : totaux par jour et par utilisateur, coût moyen, crédit (test)
- [ ] Un vrai appel en production avec son coût sur `/admin/costs`
- [ ] Un merge sur `main` déploie automatiquement

## Journal du ticket

- 2026-12-14 : créé et développé avec Claude Code.
