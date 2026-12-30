---
id: JU-009
titre: Page /legal, AiBadge et suppression de compte
statut: en revue
branche: feature/legal
créé: 2026-12-06
mis-à-jour: 2026-12-28
---
## Contexte

O7. À compléter après l'activité du 8 décembre (RGPD, cookies, AI Act art. 50). Cahier des charges §5 O7.

## Critères d'acceptation

- [x] `/legal` avec 3 onglets, accessible depuis le pied de page de toutes les pages
- [x] Politique de confidentialité : données, finalités, destinataires, durées (30 jours pour les matchs), transfert hors UE, droits
- [x] Fiche légale `docs/fiche-legale.md` (devoir semaine 6, à remettre le 15/12 à 18 h)
- [x] E-mail de contact publié (issue #7)
- [x] Composant `<AiBadge />` présent sur chaque sortie IA
- [x] Suppression de compte avec mot de passe, réelle et en cascade (test) : sessions faites, futures tables dans l'issue #12

## Journal du ticket

- 2026-12-06 : créé.
- 2026-12-12 : devoir « Le droit de votre produit ». Page /legal, fiche légale, cookie `sidebar:state` retiré, sessions en cascade, rotation des logs Docker, `DeleteUser` en français. Issues #7 à #16. AiBadge reste à faire avec F1 (#8).
- 2026-12-28 : AiBadge sur F1, cascade testée sur toutes les tables, export JSON des données (#16). Reste le marquage du modèle (#11).
