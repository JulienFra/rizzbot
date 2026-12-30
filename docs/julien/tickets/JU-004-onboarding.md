---
id: JU-004
titre: Case 18 ans et onboarding DatingProfile obligatoire
statut: en revue
branche: feature/onboarding
créé: 2026-12-06
mis-à-jour: 2026-12-28
---
## Contexte

O3 : à l'inscription, l'utilisateur coche « J'ai 18 ans ou plus », puis crée son DatingProfile. Cahier des charges §5 O3, §4.1.

## Critères d'acceptation

- [x] Une inscription sans la case 18 ans est refusée (FormRequest + test)
- [x] Le middleware `EnsureProfileCompleted` redirige vers l'onboarding tant que le profil n'existe pas (test)
- [x] Le FormRequest valide l'âge ≥ 18, 3 à 10 intérêts, la bio ≤ 500 et les enums
- [x] Le formulaire est utilisable en 375 px, avec des labels sur tous les champs

## Journal du ticket

- 2026-12-06 : créé.
- 2026-12-28 : fait. « Tout le monde » par défaut ; « femmes » ou « hommes » demandent un consentement explicite (art. 9).
