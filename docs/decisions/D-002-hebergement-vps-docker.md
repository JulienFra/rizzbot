---
id: D-002
titre: Hébergement sur le VPS du projet 1, en Docker Compose, derrière le nginx de l'hôte
statut: acceptée
proposée-par: julien
date: 2026-12-06
---
## Contexte

Il faut une URL de production publique dès les premières semaines, sans mise en veille qui ralentit la démo. Le VPS 82.25.58.90 héberge déjà le projet 1 (wrestlingstory).

## Décision

- Domaine : `rizzbot.82-25-58-90.sslip.io`, avec HTTPS par Certbot sur le nginx de l'hôte.
- `docker compose` (projet `rizzbot`) : `app` (php-fpm 8.4), `web` (nginx publié uniquement sur `127.0.0.1:8081`), `db` (postgres:17, sans port exposé).
- Déploiement par `deploy.yml` (SSH) à chaque push sur `main`. Le `.env` de production n'existe que sur le VPS.

## Écarté

- Un PaaS gratuit : mise en veille, donc plusieurs secondes d'attente à la première requête de démo.
- Un nouvel hébergeur : la grille d'hébergement serait à refaire, sans gain.

## Conséquences

- Le projet 1 ne doit pas être touché : un bloc `server` nginx séparé, un port différent (8081).
- TrustProxies est à configurer côté Laravel pour générer des URL en `https://`.
