---
id: D-004
titre: Pas de « mot de passe oublié » par e-mail
statut: proposée
proposée-par: julien
date: 2026-12-06
---
## Contexte

Le starter kit fournit la réinitialisation du mot de passe par e-mail. En production, aucun service d'envoi n'est configuré (`MAIL_MAILER=log`) : les liens de réinitialisation, qui sont secrets, auraient fini dans les logs Docker sans jamais être envoyés. La consigne du cours (O3) demande une authentification et deux rôles, pas de récupération par e-mail. C'est la première version du cahier des charges qui ajoutait « mot de passe oublié ».

## Décision

- L'application n'envoie aucun e-mail. Le « mot de passe oublié » reste désactivé en production : routes en 404 et lien masqué (`config/auth.php`, `password_reset_enabled`, middleware `EnsurePasswordResetEnabled`).
- Le changement de mot de passe une fois connecté (« Mon compte ») reste disponible.
- Un utilisateur qui a perdu son mot de passe contacte l'administrateur, à l'adresse des mentions légales.

## Écarté

- Un service SMTP gratuit (Brevo, Mailjet…) : un compte de plus à créer et un destinataire de données de plus à déclarer dans la politique de confidentialité (RGPD), pour une fonction secondaire dans un projet de démonstration.
- Laisser `MAIL_MAILER=log` avec la fonction active : les liens de réinitialisation fuiraient dans les logs.

## Conséquences

- Le ticket JU-010 (mailer) est abandonné.
- Aucun destinataire « service d'e-mail » dans la politique de confidentialité (JU-009).
- Si un mailer est configuré un jour, la fonction se réactive toute seule (ou avec `AUTH_PASSWORD_RESET=true`) ; il faudra alors réviser cette décision.
- La vérification d'adresse e-mail du starter kit n'est pas utilisée (pas d'e-mail envoyé).
