---
id: JU-005
titre: Policies MatchProfile, Opener et TrainingAttempt + middleware admin
statut: en revue
branche: feature/policies
créé: 2026-12-06
mis-à-jour: 2026-12-28
---
## Contexte

O3 : chaque utilisateur ne voit que ses données. L'accès à la donnée d'un autre renvoie une 404. `/admin/*` est réservé aux admins.

## Critères d'acceptation

- [x] Les 3 Policies sont enregistrées et utilisées dans les contrôleurs
- [x] Test : le MatchProfile d'un autre utilisateur renvoie une 404
- [x] Test : un utilisateur reçoit une 403 ou une 404 sur `/admin/*`

## Journal du ticket

- 2026-12-06 : créé.
- 2026-12-28 : terminé avec la Policy TrainingAttempt (F1). Les deux autres et le middleware admin viennent de la PR #19 de Florentin.
