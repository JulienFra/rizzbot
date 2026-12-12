# Déploiement de RizzBot sur le VPS

Cible : `https://rizzbot.82-25-58-90.sslip.io` sur le VPS 82.25.58.90, à côté du projet 1 (wrestlingstory), qui ne doit pas être touché. Décision : [D-002](../docs/decisions/D-002-hebergement-vps-docker.md).

```
Navigateur ──HTTPS──► nginx de l'hôte (80/443, Certbot)
                        └── rizzbot.82-25-58-90.sslip.io ──► 127.0.0.1:8081
                              docker compose (projet rizzbot)
                              web (nginx) ─► app (php-fpm) ─► db (postgres:17, sans port)
                              scheduler (php artisan schedule:work)
```

## 1. Première installation (une seule fois)

Sur le VPS, avec un utilisateur qui a accès à Docker :

```bash
# 1. Vérifier ce qui tourne déjà (le port 8081 doit être libre)
sudo ss -ltnp | grep -E ':(80|443|8081)\b'
docker ps

# 2. Récupérer le code
sudo mkdir -p /opt/rizzbot && sudo chown "$USER" /opt/rizzbot
git clone https://github.com/JulienFra/rizzbot.git /opt/rizzbot
cd /opt/rizzbot

# 3. Créer le .env de production (il n'existe QUE sur le VPS, jamais dans git)
cp .env.example .env
nano .env        # voir la liste ci-dessous
chmod 600 .env

# 4. Construire, générer la clé, démarrer
docker compose build
docker compose run --rm --no-deps app php artisan key:generate --show
#    -> copier la valeur "base64:..." dans APP_KEY= du .env
docker compose up -d
docker compose exec -T app php artisan migrate --force
docker compose exec -T app php artisan db:seed --class=ReferenceDataSeeder --force
#    comptes de démo (seulement avec DEMO_PASSWORD dans le .env) :
#    docker compose exec -T app php artisan db:seed --class=DemoSeeder --force
docker compose exec -T app php artisan optimize

# 5. Vérifier en local sur le VPS
curl -sI http://127.0.0.1:8081/up      # HTTP/1.1 200

# 6. Brancher le nginx de l'hôte et HTTPS
sudo cp deploy/nginx-host.conf /etc/nginx/sites-available/rizzbot
sudo ln -s /etc/nginx/sites-available/rizzbot /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx -d rizzbot.82-25-58-90.sslip.io

# 7. Vérifier depuis l'extérieur, puis vérifier que le projet 1 répond toujours
curl -sI https://rizzbot.82-25-58-90.sslip.io/up
curl -sI https://wrestlingstory.82-25-58-90.sslip.io
```

> Le `.env` n'est pas copié dans l'image (`.dockerignore`) : Compose passe ses valeurs en variables d'environnement (`env_file`). C'est pourquoi la clé se génère avec `--show` et se colle à la main, et pourquoi il faut relancer `docker compose up -d` après chaque modification du `.env`.

### Valeurs du `.env` de production

À partir de `.env.example`, changer :

| Variable | Valeur |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` (jamais de stack trace) |
| `APP_URL` | `https://rizzbot.82-25-58-90.sslip.io` |
| `LOG_CHANNEL` | `stderr` (lisible avec `docker compose logs app`) |
| `LOG_LEVEL` | `warning` |
| `SESSION_SECURE_COOKIE` | `true` |
| `DB_HOST` | `db` |
| `DB_PASSWORD` | un mot de passe long et aléatoire (`openssl rand -base64 32`) |
| `QUEUE_CONNECTION` | `sync` |
| `AI_DRIVER` | `fake` tant que `AiClient` n'existe pas, puis `openrouter` |
| `OPENROUTER_API_KEY`, `AI_MODEL` | à renseigner quand Florentin aura branché `AiClient` |

## 2. Mises à jour

Automatiques avec `.github/workflows/deploy.yml` (Florentin) à chaque push sur `main`. À la main, c'est la même chose :

```bash
cd /opt/rizzbot && git pull origin main
docker compose up -d --build
docker compose exec -T app php artisan migrate --force
docker compose exec -T app php artisan db:seed --class=ReferenceDataSeeder --force
docker compose exec -T app php artisan optimize
```

## 3. Dépannage

| Symptôme | Commande |
| --- | --- |
| 502 Bad Gateway | `docker compose ps` puis `docker compose logs --tail=50 app web` |
| Erreur 500 sans détail | `docker compose logs --tail=100 app` (`APP_DEBUG` reste à `false`) |
| URL en `http://` | vérifier `proxy_set_header X-Forwarded-Proto $scheme;` sur l'hôte |
| Base injoignable | `docker compose logs db`, et `DB_HOST=db` dans `.env` |
| Place disque | `docker image prune -f` après plusieurs builds |
