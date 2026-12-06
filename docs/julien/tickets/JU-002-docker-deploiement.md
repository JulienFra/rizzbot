---
id: JU-002
titre: Docker Compose et déploiement sur le VPS
statut: terminé
branche: feature/docker
créé: 2026-12-06
mis-à-jour: 2026-12-06
---
## Contexte

Mettre l'application en production sur `rizzbot.82-25-58-90.sslip.io` sans toucher au projet 1. Cahier des charges §3.2, §3.3, D-002. En retard sur le planning (30 nov. – 2 déc.) : prioritaire.

## Critères d'acceptation

- [x] `docker/php/Dockerfile` multi-étapes (node build → php:8.4-fpm + pdo_pgsql + opcache)
- [x] `docker/nginx/default.conf` avec en-têtes de sécurité de base
- [x] `docker-compose.yml` : `app`, `web` sur `127.0.0.1:8081` uniquement, `db` sans port exposé, volume `pgdata`
- [x] `deploy/nginx-host.conf` versionné
- [x] TrustProxies configuré : les URL générées sont en `https://`
- [x] `https://rizzbot.82-25-58-90.sslip.io` répond avec un certificat valide
- [x] wrestlingstory répond toujours après le déploiement

## Journal du ticket

- 2026-12-06 : créé.
- 2026-12-06 : fichiers Docker, nginx interne, compose (avec un service `scheduler` pour `matches:purge`), `deploy/nginx-host.conf`, `deploy/README.md`. TrustProxies testé (`tests/Feature/TrustProxiesTest.php`, 2 tests). Syntaxe compose validée par `docker compose config`. **Build Docker NON testé** : le moteur Docker local ne répond pas. Les cases Dockerfile, nginx et compose sont cochées pour la présence des fichiers, pas pour leur fonctionnement : à confirmer au premier build.
- 2026-12-06 : **build Docker testé en local** (Docker 29.9) avec un `.env` jetable : les 4 conteneurs démarrent (`db` healthy), `migrate --force` et `optimize` passent. `/up`, `/`, `/login` et `/register` répondent 200, `/dashboard` redirige (302) vers `/login`, `/.env` renvoie 403 et `/composer.json` 404. En-têtes de sécurité présents, assets en cache 1 an. URL en `https://` avec `X-Forwarded-Proto`. Inscription réelle en 375 px → compte en base, redirection vers le dashboard. Aucune erreur dans les logs. Reste : le VPS.
- 2026-12-06 : **déployé sur le VPS** dans `/opt/rizzbot` (clone de `main`, `.env` de production généré sur le serveur, en `chmod 600`). Build OK, 4 conteneurs, migrations OK. Sur `127.0.0.1:8081` : `/up` 200, `/.env` 403, URL en https avec `X-Forwarded-Proto`. wrestlingstory répond toujours (200). Bug trouvé : les commentaires de fin de ligne du `.env` étaient lus comme des valeurs ; corrigé sur le VPS et dans `.env.example`. Reste : nginx de l'hôte + Certbot (sudo, Julien).
- 2026-12-06 : nginx de l'hôte + Certbot posés par Julien. Vérifié depuis l'extérieur : certificat Let's Encrypt valide jusqu'au 2027-03-06, HTTP → 301 HTTPS, `/up` 200, `/.env` 403, cookies `secure; httponly; samesite=lax`, URL en https. wrestlingstory 200. Ticket terminé.
