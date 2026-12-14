---
id: FL-002
titre: F3 Opener, statistiques et admin utilisateurs et scénarios
statut: en revue
branche: Florentin28
créé: 2026-12-14
mis-à-jour: 2026-12-14
---
## Contexte

F3 et rôles (§5 du cahier des charges), prompt et sortie (§6.3 à §6.5), issues #8, #10 et #15.

## Critères d'acceptation

- [x] 3 accroches de tons différents, enregistrées seulement après une réponse valide (test)
- [x] Refus du modèle : rien n'est enregistré (test)
- [x] Ni nom, ni e-mail, ni identifiant envoyés au modèle (test)
- [x] Nom complet et coordonnées refusés à la saisie (test)
- [x] Accès à la donnée d'un autre : 404 (test)
- [x] Quota du palier appliqué (test)
- [x] Taux de réponse par ton et par application, sans appel au modèle (test)
- [x] Admin : changer un palier, créer, modifier, désactiver un scénario (test)
- [ ] Un vrai appel en production

## Journal du ticket

- 2026-12-14 : créé et développé avec Claude Code, vérifié à 375 px avec le modèle fictif.
