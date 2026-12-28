---
id: JU-008
titre: Landing page et tarifs
statut: en revue
branche: feature/landing
créé: 2026-12-06
mis-à-jour: 2026-12-28
---
## Contexte

O6 : vitrine publique. Cahier des charges §5 O6, §8.

## Critères d'acceptation

- [x] Accroche, 3 bénéfices, captures animées, tableau des tarifs, CTA « Commencer gratuitement », FAQ
- [x] Mention claire de l'IA et de ce qu'elle ne garantit pas
- [x] Bouton « Passer Premium » → « Contacte l'administrateur (démo) »

- [x] `npx vue-tsc --noEmit` passe (corriger le `tsconfig.json` du starter kit et remplacer `Welcome.vue`)

## Journal du ticket

- 2026-12-06 : créé.
- 2026-12-28 : fait. À la place d'un GIF, une démonstration animée codée dans la page (textes fictifs, bouton « Rejouer »). `vue-tsc` passe et devient bloquant en CI.
