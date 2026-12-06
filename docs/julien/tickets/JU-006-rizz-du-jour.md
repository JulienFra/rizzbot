---
id: JU-006
titre: F1 Rizz du jour (front et back)
statut: ouvert
branche: feature/rizz-du-jour
créé: 2026-12-06
mis-à-jour: 2026-12-06
---
## Contexte

O1 entraînement. Dépend de l'interface `AiClient` (Florentin) : se mettre d'accord tôt sur la signature, puis coder contre `FakeAiProvider`. Cahier des charges §5 F1, §6.2.

## Critères d'acceptation

- [ ] Le scénario du jour est choisi parmi les scénarios actifs non joués, en privilégiant la compétence la plus faible
- [ ] Réponse de 10 à 500 caractères (FormRequest)
- [ ] Sortie IA validée : 5 compétences, entiers de 0 à 10
- [ ] `total_score` calculé dans le code (moyenne pondérée × 10)
- [ ] Affichage des barres, points forts, axes et exemple, avec `<AiBadge />`, sans `v-html`
- [ ] Indicateur « Le coach réfléchit… » et brouillon conservé en cas d'erreur
- [ ] Test : une réponse Fake est enregistrée avec ses 5 scores

## Journal du ticket

- 2026-12-06 : créé.
