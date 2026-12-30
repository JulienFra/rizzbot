# JU-011, injections et hors sujet

Statut : en revue.

Demande : « je ne veux pas d'injection ou de chat autre que le rizz ».

- [x] Le serveur refuse les consignes évidentes avant l'appel (`NoAiInstruction`) : réponse, profil du match, profil personnel.
- [x] Le modèle dit d'abord si le texte est un message (`is_message`). Sinon, rien n'est noté ni enregistré, et l'essai compte dans le quota.
- [x] Les fausses balises sont retirées et un rappel suit le texte de l'utilisateur.
- [x] Cas d'évaluation ajoutés et rejoués avec de vrais modèles.
