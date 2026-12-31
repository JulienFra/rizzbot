# JU-011, injections, hors sujet et insultes

Statut : terminé (PR #31).

Demande : « je ne veux pas d'injection ou de chat autre que le rizz », puis « pas d'insultes, que ça soit assez respectueux ».

- [x] Le serveur refuse les consignes évidentes avant l'appel (`NoAiInstruction`) : réponse, profil du match, profil personnel.
- [x] Le modèle donne d'abord un verdict (ok, hors sujet, irrespectueux). S'il n'est pas « ok », rien n'est noté ni enregistré, et l'essai compte dans le quota.
- [x] Les insultes évidentes sont refusées avant l'appel (`NoInsult`).
- [x] Les fausses balises sont retirées et un rappel suit le texte de l'utilisateur.
- [x] Cas d'évaluation ajoutés et rejoués avec de vrais modèles.
