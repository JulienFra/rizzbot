---
id: JU-010
titre: Configurer un vrai mailer pour réactiver « mot de passe oublié »
statut: abandonné
branche: feature/mailer
créé: 2026-12-06
mis-à-jour: 2026-12-06
---
## Contexte

O3 exige le « mot de passe oublié » du starter kit. En production, `MAIL_MAILER=log` aurait écrit les liens de réinitialisation dans les logs Docker sans jamais les envoyer : la fonction est donc désactivée tant qu'un vrai mailer n'est pas configuré (`config/auth.php`, `password_reset_enabled`, PR fix/security-hardening).

## Critères d'acceptation

- [ ] Un service SMTP gratuit est choisi et noté dans une décision (D-00N), avec sa politique RGPD
- [ ] Identifiants SMTP uniquement dans le `.env` du VPS
- [ ] Le lien « Mot de passe oublié ? » apparaît sur `/login` en production
- [ ] Un e-mail de réinitialisation est bien reçu, et aucun lien n'apparaît dans `docker compose logs`
- [ ] La politique de confidentialité (`/legal`) mentionne ce destinataire

## Journal du ticket

- 2026-12-06 : créé après l'audit de sécurité.
- 2026-12-06 : abandonné. Julien ne veut pas d'envoi d'e-mail ; « mot de passe oublié » reste désactivé (D-004).
