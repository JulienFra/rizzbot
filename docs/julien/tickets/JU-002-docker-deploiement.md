---
id: JU-002
titre: Docker Compose et déploiement sur le VPS
statut: ouvert
branche: feature/docker
créé: 2026-12-06
mis-à-jour: 2026-12-06
---
## Contexte

Mettre l'application en production sur `rizzbot.82-25-58-90.sslip.io` sans toucher au projet 1. Cahier des charges §3.2, §3.3, D-002. En retard sur le planning (30 nov. – 2 déc.) : prioritaire.

## Critères d'acceptation

- [ ] `docker/php/Dockerfile` multi-étapes (node build → php:8.4-fpm + pdo_pgsql + opcache)
- [ ] `docker/nginx/default.conf` avec en-têtes de sécurité de base
- [ ] `docker-compose.yml` : `app`, `web` sur `127.0.0.1:8081` uniquement, `db` sans port exposé, volume `pgdata`
- [ ] `deploy/nginx-host.conf` versionné
- [ ] TrustProxies configuré : les URL générées sont en `https://`
- [ ] `https://rizzbot.82-25-58-90.sslip.io` répond avec un certificat valide
- [ ] wrestlingstory répond toujours après le déploiement

## Journal du ticket

- 2026-12-06 : créé.
