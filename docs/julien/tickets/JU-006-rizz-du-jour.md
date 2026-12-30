---
id: JU-006
titre: F1 Rizz du jour (front et back)
statut: en revue
branche: feature/rizz-du-jour
créé: 2026-12-06
mis-à-jour: 2026-12-28
---
## Contexte

O1 entraînement. Dépend de l'interface `AiClient` (Florentin) : se mettre d'accord tôt sur la signature, puis coder contre `FakeAiProvider`. Cahier des charges §5 F1, §6.2.

## Critères d'acceptation

- [x] Le scénario du jour est choisi parmi les scénarios actifs non joués, en privilégiant la compétence la plus faible
- [x] Réponse de 10 à 500 caractères (FormRequest)
- [x] Sortie IA validée : 5 compétences, entiers de 0 à 10
- [x] `total_score` calculé dans le code (moyenne pondérée × 10)
- [x] Affichage des barres, points forts, axes et exemple, avec `<AiBadge />`, sans `v-html`
- [x] Indicateur « Le coach réfléchit… » et brouillon conservé en cas d'erreur
- [x] Test : une réponse Fake est enregistrée avec ses 5 scores

## Journal du ticket

- 2026-12-06 : créé.
- 2026-12-28 : fait (pages, service, prompt, choix du scénario, tests). Testé avec l'IA factice seulement.
