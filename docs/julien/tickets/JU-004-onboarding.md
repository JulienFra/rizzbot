---
id: JU-004
titre: Case 18 ans et onboarding DatingProfile obligatoire
statut: ouvert
branche: feature/onboarding
créé: 2026-12-06
mis-à-jour: 2026-12-06
---
## Contexte

O3 : à l'inscription, l'utilisateur coche « J'ai 18 ans ou plus », puis crée son DatingProfile. Cahier des charges §5 O3, §4.1.

## Critères d'acceptation

- [ ] Une inscription sans la case 18 ans est refusée (FormRequest + test)
- [ ] Le middleware `EnsureProfileCompleted` redirige vers l'onboarding tant que le profil n'existe pas (test)
- [ ] Le FormRequest valide l'âge ≥ 18, 3 à 10 intérêts, la bio ≤ 500 et les enums
- [ ] Le formulaire est utilisable en 375 px, avec des labels sur tous les champs

## Journal du ticket

- 2026-12-06 : créé.
