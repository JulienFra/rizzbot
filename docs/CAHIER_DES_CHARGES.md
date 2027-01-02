# Cahier des charges — RizzBot

> Projet 2 — Projet d'intégration de développement (5IDEV) · Binôme
> Binôme : **Julien** (membre A, GitHub `JulienFra`) · **Florentin** (membre B, GitHub `Florentin28`)
> Production : `https://rizzbot.82-25-58-90.sslip.io`
> Remise : dimanche 3 janvier 2027, 23 h 59 · Revue n°2 : 15 décembre 2026 · Oral : 5 janvier 2027

Ce document est la référence du projet. **Claude Code doit le lire avant toute tâche** et respecter la section « Instructions pour Claude Code » en fin de fichier.

---

## 1. Concept

RizzBot est un **coach de séduction par message** pour adultes (18 ans et plus) qui utilisent des applications de rencontre.

Le produit a deux fonctions :

1. **L'entraînement quotidien (« le Rizz du jour »).** Chaque jour, l'utilisateur reçoit une situation de conversation (un message reçu, une bio de match, une relance après un silence…). Il écrit sa réponse et l'IA la note sur plusieurs compétences, avec des conseils. Au fil des jours, l'application montre son **évolution** par compétence.
   - Free : 1 Rizz par jour.
   - Premium : 5 Rizz par jour, et un onglet « S'améliorer » pour choisir la compétence à travailler.
2. **Le générateur d'accroche (« Opener »).** L'utilisateur colle le profil textuel d'un match (bio, centres d'intérêt, réponses aux questions du profil). L'IA propose **3 premiers messages** personnalisés, à partir du profil du match **et** du profil de l'utilisateur (rempli à l'inscription). L'utilisateur choisit l'accroche qu'il envoie, puis indique s'il a reçu une réponse.

Le public visé : les 18-30 ans actifs sur Tinder, Bumble, Hinge…, qui manquent d'inspiration ou de confiance pour écrire.

Valeur du produit : on ne demande pas « écris-moi un message ». L'application **connaît le profil de l'utilisateur**, **structure** les retours en scores, **mémorise** la progression et **mesure** ce qui fonctionne (taux de réponse par ton d'accroche).

### Phrase O1

- **Entraînement :** l'utilisateur fournit **sa réponse à un scénario** → le modèle produit **des scores par compétence (JSON) et des conseils** → l'application **les enregistre, calcule la progression (moyennes, courbes, série de jours, niveau) et l'affiche sur le tableau « Mon évolution »**, sans rappeler le modèle.
- **Opener :** l'utilisateur fournit **le profil d'un match** → le modèle produit **3 accroches typées (ton, angle)** → l'application **les enregistre, permet d'en marquer une comme envoyée puis d'indiquer s'il y a eu une réponse, et calcule le taux de réponse par ton**, sans rappeler le modèle.

---

## 2. Acteurs et rôles

| Rôle | Accès |
|---|---|
| **Visiteur** | Landing page, tarifs, pages légales, inscription, connexion |
| **Utilisateur Free** | Profil, 1 Rizz par jour, 3 Openers par jour, son historique et son évolution |
| **Utilisateur Premium** | Comme Free, avec 5 Rizz par jour et 20 Openers par jour. Choisit la compétence à travailler (onglet « S'améliorer ») et le ton des accroches |
| **Administrateur** | Tableau de bord des coûts, gestion des utilisateurs et de leur palier, gestion des scénarios, simulateur de pannes IA |

Les quotas sont **provisoires**. Ils seront recalculés à partir des coûts observés (voir §8).

Chaque utilisateur ne voit **que ses propres données**. Cette règle est vérifiée **côté serveur** par des Policies Laravel, jamais seulement dans l'interface.

---

## 3. Stack et infrastructure

### 3.1 Stack

| Couche | Choix |
|---|---|
| Backend | **Laravel 12** (PHP 8.4) |
| Frontend | **Vue 3 + Inertia.js** (starter kit Vue officiel de Laravel), TypeScript, Tailwind |
| Base de données | **PostgreSQL 17** |
| IA | **OpenRouter** (API compatible OpenAI), appels **uniquement côté serveur** |
| Tests | Pest |
| Lint | Laravel Pint (PHP), ESLint et Prettier (JS/TS) |
| Conteneurs | Docker et Docker Compose |
| CI/CD | GitHub Actions |
| Hébergement | VPS existant (82.25.58.90), nginx de l'hôte en reverse proxy, Certbot (Let's Encrypt) |
| Domaine | `rizzbot.82-25-58-90.sslip.io` (sslip.io, gratuit) |

⚠️ La stack et l'hébergeur doivent être **validés par le professeur** avant de coder. Vérifier aussi que Laravel et Vue diffèrent bien des frameworks du projet 1.

### 3.2 Architecture

```
Navigateur ──HTTPS──► nginx de l'hôte (80/443, Certbot)
                        ├── wrestlingstory.82-25-58-90.sslip.io ──► projet 1 (inchangé)
                        └── rizzbot.82-25-58-90.sslip.io ──► 127.0.0.1:8081
                                                              │
                              docker compose (projet rizzbot) │
                              ┌───────────────────────────────▼──┐
                              │ web  (nginx:alpine) :80          │
                              │ app  (php-fpm 8.4, Laravel)      │──► OpenRouter (HTTPS)
                              │ db   (postgres:17, volume)       │
                              └──────────────────────────────────┘
```

- `db` n'expose **aucun port** vers l'extérieur et n'est joignable que sur le réseau Docker interne.
- `web` est publié sur `127.0.0.1:8081` uniquement, pas sur `0.0.0.0`.
- Les assets Vue sont compilés dans un **Dockerfile multi-étapes** : une étape Node pour `npm run build`, puis une étape PHP finale.

### 3.3 Fichiers attendus

```
docker/
  php/Dockerfile          # multi-stage : node build → php:8.4-fpm + pdo_pgsql, opcache
  nginx/default.conf      # nginx interne : root /var/www/html/public, fastcgi vers app:9000
docker-compose.yml        # services app, web, db ; volume pgdata
.env.example              # sans aucun secret réel
deploy/nginx-host.conf    # bloc server à copier sur l'hôte (voir ci-dessous)
.github/workflows/ci.yml
.github/workflows/deploy.yml
```

Bloc nginx de l'hôte (`/etc/nginx/sites-available/rizzbot`) :

```nginx
server {
    listen 80;
    server_name rizzbot.82-25-58-90.sslip.io;

    client_max_body_size 5m;

    location / {
        proxy_pass http://127.0.0.1:8081;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_read_timeout 60s;
    }
}
```

Puis, sur l'hôte :

```bash
sudo ln -s /etc/nginx/sites-available/rizzbot /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx -d rizzbot.82-25-58-90.sslip.io
```

Côté Laravel, configurer **TrustProxies** pour faire confiance au proxy. Sinon, les URL générées sont en `http://`.

### 3.4 CI/CD (GitHub Flow)

- `main` = production. Chaque merge sur `main` déclenche un déploiement.
- Une branche `feature/<nom>` par fonctionnalité, ouverte en **Pull Request** et **relue par l'autre membre du binôme** avant le merge.
- **`ci.yml`** (sur chaque PR) : `composer install`, `pint --test`, `npm ci`, `npm run lint`, `npm run build`, puis `php artisan test` avec un service PostgreSQL et `AI_DRIVER=fake`.
- **`deploy.yml`** (push sur `main`, après la CI) : connexion SSH au VPS, puis :
  ```bash
  cd /opt/rizzbot && git pull origin main
  docker compose up -d --build
  docker compose exec -T app php artisan migrate --force
  docker compose exec -T app php artisan optimize
  ```
  Secrets GitHub : `VPS_HOST`, `VPS_USER`, `VPS_SSH_KEY`. Le `.env` de production existe **uniquement sur le VPS**.

---

## 4. Modèle de données

### 4.1 Entités métier (O2 : au moins 4, hors utilisateurs, paliers, journal et conversations)

| Entité | Rôle | Champs principaux |
|---|---|---|
| **DatingProfile** | Profil de l'utilisateur, rempli à l'inscription (1-1 avec User) | `user_id` (unique), `display_name`, `age` (≥ 18), `looking_for` (femmes/hommes/tous), `interests` (json, 3 à 10 tags), `humor_style` (enum : pince-sans-rire, absurde, taquin, bienveillant…), `bio` (≤ 500 car.), `goal` (enum : sérieux, casual, amitié, je ne sais pas) |
| **Skill** | Compétence évaluée | `slug` (unique), `name`, `description` : humour, originalité, personnalisation, confiance, respect |
| **Scenario** | Banque de situations d'entraînement (gérée par l'admin) | `title`, `context` (texte de la situation), `difficulty` (1-3), `skill_focus_id` → Skill, `is_active` |
| **TrainingAttempt** | Un « Rizz » joué | `user_id`, `scenario_id`, `answer` (≤ 500 car.), `total_score` (0-100), `strengths` (json), `improvements` (json), `improved_example`, `ai_call_id`, `played_on` (date) |
| **AttemptScore** | Score d'une tentative pour une compétence | `training_attempt_id`, `skill_id`, `score` (0-10). Unique (`attempt`, `skill`) |
| **MatchProfile** | Profil d'un match collé par l'utilisateur | `user_id`, `nickname` (pseudo, **pas de nom complet**), `platform` (enum), `bio`, `interests` (json), `prompts` (texte), `expires_at` (suppression auto, voir §7) |
| **Opener** | Accroche générée | `match_profile_id`, `message` (≤ 300 car.), `tone` (enum : drôle, curieux, direct, bienveillant), `angle` (texte court), `status` (enum : proposé, envoyé, réponse reçue, sans réponse), `ai_call_id` |

### 4.2 Entités techniques

| Entité | Champs |
|---|---|
| **User** | `name` (**pseudo** : 3 à 20 caractères ASCII, lettres, chiffres, `-` et `_`, sans espace, unique sans tenir compte de la casse, noms réservés refusés), `email` (stocké en minuscules, unique), `password` (8 à 72 caractères, haché), `role` (user, admin), `tier_id`, `age_confirmed_at` |
| **Tier** | `slug` (free, premium), `name`, `price_cents`, `daily_training_quota`, `daily_opener_quota` |
| **AiCall** (journal, O4) | `user_id`, `feature` (training, opener), `model`, `prompt_tokens`, `completion_tokens`, `cost_usd` (decimal 10,6), `duration_ms`, `success` (bool), `error_type` (nullable : timeout, provider_down, credit_exhausted, invalid_response), `created_at` |
| **Setting** | `key`, `value` (dont `ai_simulation`) |

### 4.3 Relations et intégrité

- User 1-1 DatingProfile ; User N-1 Tier ; User 1-N TrainingAttempt, MatchProfile, AiCall.
- TrainingAttempt N-1 Scenario ; TrainingAttempt 1-N AttemptScore ; AttemptScore N-1 Skill.
- MatchProfile 1-N Opener.
- Clés étrangères avec `cascadeOnDelete` depuis User : supprimer un compte supprime toutes ses données (O7).
- `Scenario` : `restrictOnDelete` s'il a des tentatives. On le désactive avec `is_active` au lieu de le supprimer.
- Toutes les entrées passent par des **FormRequest** : longueurs maximales, enums, âge ≥ 18.
- La validation se fait **côté serveur** : retirer `required`, `type="email"` ou `maxlength` dans le navigateur ne change rien. Les attributs HTML ne sont qu'un confort. Les règles du pseudo s'appliquent à l'inscription **et** à la modification du profil, et un index unique sur `lower(name)` les garantit en base.

### 4.4 Seeders (données de démo)

- 3 comptes : `admin@rizzbot.test`, `free@rizzbot.test`, `premium@rizzbot.test` (mot de passe documenté dans le README).
- 5 Skills et 2 Tiers.
- Une vingtaine de Scenarios variés (3 niveaux).
- 30 jours de TrainingAttempts fictifs pour le compte premium, pour que la courbe d'évolution soit parlante en démo.
- Quelques MatchProfiles et Openers aux statuts variés.
- Des AiCalls fictifs sur 14 jours, pour le tableau de bord admin.

---

## 5. Exigences fonctionnelles

### O1 — Fonctionnalités IA centrales

**F1. Rizz du jour (entraînement)**
1. La page « Entraînement » affiche le scénario du jour, choisi parmi les scénarios actifs que l'utilisateur n'a pas encore joués, en privilégiant sa compétence la plus faible. Il ne change pas tant qu'il n'est pas joué. Un utilisateur Premium a en plus l'onglet « S'améliorer », où il choisit la compétence : ces exercices comptent dans le même quota et ne changent pas le Rizz du jour.
2. L'utilisateur écrit sa réponse (10 à 500 caractères) et l'envoie.
3. Le serveur vérifie le quota, appelle le modèle avec `response_format` en JSON schema, puis **valide** la sortie (Laravel Validator : chaque score est un entier de 0 à 10 et les 5 compétences sont présentes).
4. L'application enregistre une `TrainingAttempt` et 5 `AttemptScore`, et calcule `total_score` **côté code** (moyenne pondérée × 10). Ce calcul ne vient pas du modèle.
5. Elle affiche les scores (barres), les points forts, les axes d'amélioration et un exemple amélioré, avec le badge « Généré par IA ».

**F2. Mon évolution** (sans appel IA)
- Une courbe de la moyenne par compétence sur 7 et 30 jours.
- La comparaison « cette semaine vs semaine dernière » par compétence, avec une flèche ↑ ou ↓.
- La série de jours consécutifs joués (*streak*), la meilleure note et un niveau calculé (par exemple : Débutant < 40 ≤ Confirmé < 70 ≤ Rizz Master).
- La compétence la plus faible est mise en avant (« À travailler : personnalisation »).

**F3. Opener**
1. L'utilisateur crée un MatchProfile : pseudo, plateforme, bio (≤ 1 000 car.), centres d'intérêt, réponses aux questions du profil. Le formulaire comporte un rappel : **pas de nom complet, pas de coordonnées, pas de photo**.
2. Il clique sur « Générer des accroches ». Le serveur vérifie le quota, envoie au modèle le profil de l'utilisateur **et** le profil du match, et reçoit 3 accroches en JSON.
3. L'application valide la sortie (3 éléments, `message` ≤ 300 caractères, `tone` dans l'enum) et enregistre 3 `Opener` au statut « proposé ».
4. L'utilisateur peut copier une accroche, la marquer « envoyé », puis « réponse reçue » ou « sans réponse ».
5. La page « Stats openers » affiche le taux de réponse par ton et par plateforme, calculé en SQL, sans appel IA.

### O2 — Domaine persistant

Voir §4. Les migrations, les contraintes, les FormRequest et les seeders sont obligatoires.

### O3 — Comptes, rôles et responsive

- L'authentification utilise le starter kit (inscription, connexion, changement de mot de passe dans « Mon compte »).
- **Pas de « mot de passe oublié » par e-mail** (décision D-004) : l'application n'envoie aucun e-mail. Les routes de réinitialisation renvoient 404 et le lien est masqué tant que `MAIL_MAILER=log` en production (`config/auth.php`). Un utilisateur qui a perdu son mot de passe contacte l'administrateur, à l'adresse des mentions légales.
- **À l'inscription**, l'utilisateur coche « J'ai 18 ans ou plus » (champ obligatoire) puis passe par un **onboarding obligatoire** qui crée son DatingProfile. Tant que ce profil n'existe pas, le middleware `EnsureProfileCompleted` redirige vers l'onboarding.
- Un middleware `admin` protège les routes `/admin/*`.
- Des Policies protègent `MatchProfile`, `Opener` et `TrainingAttempt` : l'accès aux données d'un autre utilisateur renvoie une **404**.
- L'interface est **mobile first**, testée en 375 px de large, avec une navigation par barre en bas sur mobile.

### O4 — Journal des appels et coûts

- **Tout** appel au modèle passe par `App\Services\Ai\AiClient`, qui enregistre un `AiCall` **dans tous les cas**, succès comme échec.
- Les jetons proviennent du champ `usage` de la réponse OpenRouter. Le coût est lu dans `usage.cost` s'il est présent. Sinon, il est calculé à partir des prix au million de jetons définis dans `config/ai.php`.
- **Tableau de bord admin `/admin/costs`** :
  - Les totaux par jour sur 30 jours : appels, jetons entrée et sortie, coût, taux d'échec, avec un graphique.
  - Les totaux par utilisateur : appels, coût, palier.
  - Le coût moyen par action (training et opener), qui sert au calcul du pricing.
  - Le crédit consommé depuis le début du projet par rapport au plafond de 1 € (le journal est en USD ; conversion avec `AI_EUR_PER_USD`).
- **Quotas** : `App\Services\QuotaService` compte les appels **réussis** du jour (fuseau Europe/Brussels) par fonctionnalité et les compare au palier. Quota atteint : réponse 429 et message clair (« Reviens demain ou passe Premium »). Un échec IA **ne consomme pas** de quota.
- Garde-fous globaux, vérifiés par `AiClient` avant chaque appel :
  - **journalier** : au-delà de `AI_DAILY_BUDGET_USD` (0,03 $) dépensés aujourd'hui, plus aucun appel, ce qui protège contre une boucle ;
  - **cumulé** : au-delà de `AI_TOTAL_BUDGET_USD` (0,95 $, sous le plafond de 1 € de la clé) dépensés depuis le début, plus aucun appel.
  - Les deux renvoient l'erreur « crédit épuisé » (O5).
  - Pourquoi : la clé est plafonnée à 1 € pour **tout** le projet ; 0,10 $/jour sur ~4 semaines aurait dépassé ce plafond.
- Le rate limiting Laravel s'ajoute aux quotas : 5 requêtes IA par minute et par utilisateur au maximum.

### O5 — Expérience d'erreur IA

| Cas | Détection | Message affiché |
|---|---|---|
| Délai dépassé | `Http::timeout(20)` → `ConnectionException` | « Le coach met trop de temps à répondre. Ta réponse est conservée, réessaie dans un instant. » |
| Fournisseur en panne | HTTP 5xx, 502, 503 | « Le service IA est momentanément indisponible. » |
| Crédit épuisé | HTTP 402 ou budget journalier dépassé | « Le service IA est en pause pour aujourd'hui. » |
| Réponse inexploitable | JSON invalide ou validation échouée (après **1 nouvel essai** automatique) | « Le coach a répondu quelque chose d'incompréhensible. Réessaie. » |

- La saisie est **conservée** (état du formulaire Inertia et brouillon en `localStorage` protégé par try/catch).
- L'historique, l'évolution, les stats, le profil et les pages légales restent accessibles.
- **Jamais de stack trace** : `APP_DEBUG=false` en production et gestion centralisée des exceptions `AiException` vers un message utilisateur.
- **Simulateur (admin)** : sur `/admin/settings`, un sélecteur `ai_simulation` propose `none | timeout | provider_down | credit_exhausted | invalid_response`. Quand il n'est pas sur `none`, `AiClient` produit l'erreur correspondante sans appeler OpenRouter. Ce simulateur est à montrer à la revue n°2.
- Il existe aussi un driver `AI_DRIVER=fake` (`FakeAiProvider`) pour les tests et le développement local, qui renvoie des réponses déterministes.

### O6 — Vitrine et pricing

- **La landing page `/`** (publique) comporte une accroche, 3 bénéfices, des captures animées (GIF ou vidéo courte de l'entraînement et de l'opener), le tableau des tarifs, un CTA « Commencer gratuitement » et une FAQ. Elle indique **clairement** que le produit utilise l'IA et ce qu'elle ne garantit pas : pas de garantie de *match* ni de réponse, et des conseils qui peuvent se tromper.
- **Les paliers** : Free (0 €) et Premium (par exemple 4,99 €/mois, à justifier, voir §8).
- **Il n'y a pas de paiement réel** : sur `/admin/users`, l'administrateur change le palier d'un utilisateur. Le bouton « Passer Premium » côté utilisateur affiche « Contacte l'administrateur (démo) ».

### O7 — Pages légales

- La page `/legal` comporte trois onglets : **Mentions légales**, **Politique de confidentialité** et **Transparence IA**. Elle est accessible depuis le pied de page et le menu.
- La politique de confidentialité doit couvrir :
  - les données collectées (compte, profil, réponses, profils de matchs) ;
  - les finalités ;
  - les destinataires (OpenRouter, société américaine, puis le fournisseur du modèle) ;
  - les durées de conservation (profils de matchs : 30 jours) ;
  - le transfert hors UE (clauses contractuelles types) ;
  - les droits de l'utilisateur.
- **Données de tiers** : le profil d'un match concerne une autre personne. On applique la minimisation (pseudo uniquement, pas de photo ni de coordonnées) et la suppression automatique après 30 jours (commande planifiée `matches:purge`).
- Le **composant `<AiBadge />`** (« Généré par IA ») apparaît sur **chaque** sortie du modèle.
- La page « Mon compte » propose **« Supprimer mon compte et mes données »**, avec une confirmation par mot de passe et une suppression en cascade réelle (pas de soft delete).
- Pas de cookies tiers ni de traqueur. Seuls le cookie de session et le cookie CSRF existent, ce que la page mentionne.
- L'analyse détaillée sera complétée après l'activité du 8 décembre (mentions légales, cookies, RGPD, AI Act art. 50).

---

## 6. Intégration IA

### 6.1 Appel OpenRouter

```
POST https://openrouter.ai/api/v1/chat/completions
Authorization: Bearer ${OPENROUTER_API_KEY}
```

Corps type :

```json
{
  "model": "<config('ai.model')>",
  "messages": [ { "role": "system", "content": "..." }, { "role": "user", "content": "..." } ],
  "response_format": { "type": "json_schema", "json_schema": { "name": "...", "strict": true, "schema": { } } },
  "temperature": 0.7,
  "max_tokens": 600,
  "provider": { "data_collection": "deny", "zdr": true }
}
```

- Le modèle est **configurable** (`AI_MODEL` dans `.env`) et n'est jamais codé en dur.
- **Choix du modèle (à faire et justifier dans le rapport)** : comparer 2 ou 3 modèles bon marché qui prennent en charge le JSON schema sur OpenRouter, sur la qualité des retours (10 scénarios tests), le coût par action, la latence et le fournisseur (un fournisseur européen comme Mistral, avec l'option `only`, est un argument RGPD). **Ne pas utiliser les variantes `:free`** pour la démo.
- Une estimation à faire valider avec le journal : un entraînement fait environ 700 jetons en entrée et 350 en sortie. Un opener fait environ 900 en entrée et 300 en sortie.

### 6.2 Sortie de l'entraînement (JSON schema)

```json
{
  "verdict": "ok|hors_sujet|irrespectueux",
  "scores": { "humour": 0, "originalite": 0, "personnalisation": 0, "confiance": 0, "respect": 0 },
  "strengths": ["..."],
  "improvements": ["..."],
  "improved_example": "..."
}
```

Si `verdict` vaut `hors_sujet` (injection, demande sans rapport) ou `irrespectueux` (insulte, menace, propos sexuel), le reste est ignoré : rien n'est noté ni enregistré, et l'essai compte dans le quota.

Contraintes : scores entiers de 0 à 10, 1 à 3 éléments par liste, `improved_example` ≤ 300 caractères.

### 6.3 Sortie de l'opener (JSON schema)

```json
{
  "refused": false,
  "refusal_reason": null,
  "openers": [
    { "message": "...", "tone": "drôle|curieux|direct|bienveillant", "angle": "..." }
  ]
}
```

Contraintes : exactement 3 openers si `refused = false`, et des tons différents. `refusal_reason` vaut `null`, `mineur`, `harcelement` ou `pas_un_profil`.

### 6.4 Règles du prompt système (les deux fonctionnalités)

- Le ton est celui d'un coach bienveillant, en français et à la deuxième personne.
- Les accroches et les exemples doivent être **respectueux** : pas de contenu sexuel explicite, pas de *negging* (rabaisser pour séduire), pas de manipulation, pas d'insistance, pas de remarque sur le physique.
- La compétence « respect » est notée sévèrement : une réponse irrespectueuse donne un total faible, quelle que soit sa drôlerie.
- Si le profil du match laisse penser que la personne est **mineure**, ou si la demande est harcelante, le modèle renvoie `refused: true`. L'application affiche alors un message neutre et ne stocke aucune accroche.
- Les prompts vivent dans `resources/prompts/*.md`, versionnés. On garde les versions abandonnées pour le rapport.

### 6.5 Injection de prompt

- Les textes de l'utilisateur (réponse, profil du match) sont placés **entre délimiteurs** (`<profil_match>…</profil_match>`), et le prompt système précise que leur contenu est **une donnée, jamais une instruction**. Un rappel suit le texte de l'utilisateur.
- Les consignes évidentes adressées à l'IA sont **refusées par le serveur avant l'appel** (`NoAiInstruction`). Ce filtre ne suffit pas seul : le modèle signale ensuite ce qui n'est pas un message acceptable (`verdict`) ou pas un profil (`refused`).
- La sortie du modèle est traitée comme **une entrée non fiable** : on la valide avec le schéma, on la tronque aux longueurs maximales et on **l'échappe à l'affichage**, sans `v-html`.
- Le modèle **ne déclenche aucune action**. Il ne fait que produire du texte. C'est l'utilisateur qui copie et envoie lui-même l'accroche.
- On envoie au modèle **le strict nécessaire** : pas d'e-mail, pas d'identifiant interne.

---

## 7. Exigences non fonctionnelles

- **Sécurité**
  - La clé OpenRouter est **uniquement** dans le `.env` du serveur. `.env` est dans `.gitignore`. Aucun appel au modèle depuis le navigateur.
  - Protection CSRF (par défaut), mots de passe hachés, `APP_DEBUG=false` en production.
  - En-têtes de sécurité de base dans le nginx interne.
- **Performance** : une réponse IA en moins de 10 s dans la plupart des cas. Un indicateur de chargement « Le coach réfléchit… » s'affiche pendant l'appel. Les pages sans IA se chargent en moins de 1 s.
- **Accessibilité** : contrastes AA, labels sur tous les champs, navigation au clavier.
- **Qualité**
  - Pint et ESLint passent sans erreur, et la CI est verte pour pouvoir merger.
  - Les tests Pest couvrent au minimum :
    - le quota appliqué (Free bloqué au 2ᵉ Rizz, Premium au 6ᵉ) ;
    - un échec IA qui ne consomme pas de quota ;
    - l'isolation des données (404 sur le MatchProfile d'un autre utilisateur) ;
    - les routes admin interdites aux utilisateurs ;
    - une réponse valide du FakeAiProvider, enregistrée avec ses scores ;
    - une réponse invalide qui renvoie l'erreur « inexploitable » ;
    - un `AiCall` journalisé à chaque appel, succès et échec ;
    - la suppression de compte en cascade.
- **Données personnelles** : purge automatique des MatchProfiles et de leurs Openers après 30 jours (`schedule:run` via cron sur l'hôte ou un conteneur `scheduler`).

---

## 8. Pricing (à compléter avec les vrais coûts)

Formule à documenter dans le rapport, avec les valeurs du tableau de bord :

```
c_t = coût moyen d'un entraînement (journal)
c_o = coût moyen d'un opener (journal)

Coût max Free / mois    = 30 × (1 × c_t + 3 × c_o)
Coût max Premium / mois = 30 × (5 × c_t + 20 × c_o)

Marge Premium = prix Premium HT − coût max Premium − frais (hébergement réparti, paiement ~3 %)
```

On ajuste les quotas pour que le Free reste un coût marketing acceptable et que la marge Premium soit supérieure à 80 %. Le raisonnement va dans le rapport, avec une capture du tableau de bord.

---

## 9. Hors périmètre

- Le paiement réel.
- L'envoi automatique de messages sur les applications de rencontre et le scraping de Tinder, Bumble, etc.
- L'analyse de **photos** ou de captures d'écran de profils (données de tiers, coût de la vision). Envisageable seulement en bonus, avec un floutage et sans aucun stockage.
- L'application mobile native : le site responsive suffit.

## 10. Fonctionnalités supplémentaires (après O1 à O7 uniquement)

À choisir (1 ou 2, bien faites) :

1. **Sorties en JSON schema strict** : déjà prévues et à valoriser dans le rapport.
2. **Bilan hebdomadaire IA** (chaînage) : un résumé en texte généré à partir des scores **déjà stockés**, et mis en cache pour la semaine.
3. **Cache des openers** : un hash du couple (profil utilisateur, profil du match) évite un second appel pour une demande identique.
4. **Évaluation automatique des sorties** : une commande `ai:eval` passe 10 scénarios de référence et vérifie la cohérence des scores. Elle sert à comparer les modèles et les prompts.
5. **Deux langues** (FR et EN).

---

## 11. Planning et répartition (binôme A / B)

Les rôles tournent chaque semaine (lead technique, référent QA, référent déploiement). Chaque membre fait **au moins une PR significative par semaine**, avec des étapes de test décrites.

| Période | Membre A : Julien | Membre B : Florentin |
|---|---|---|
| **30 nov. – 2 déc.** | Validation prof · dépôt · Laravel + starter kit Vue · Docker Compose · déploiement sur le VPS (nginx hôte + Certbot) | CI (`ci.yml`) + CD (`deploy.yml`) · page d'accueil provisoire en production |
| **3 – 6 déc.** | Migrations, modèles et seeders (§4) · onboarding DatingProfile · Policies | `AiClient` + OpenRouter + `FakeAiProvider` + journal `AiCall` · premier appel réel côté serveur |
| **7 – 10 déc.** | F1 Rizz du jour (front et back) · F2 Mon évolution | F3 Opener · stats openers · `QuotaService` |
| **11 – 14 déc.** | Landing page + pricing · page `/legal` · suppression de compte · `AiBadge` | Dashboard admin coûts · gestion des utilisateurs et paliers · simulateur de pannes (O5) · gestion des scénarios |
| **15 déc.** | **Revue n°2** : démo en production, captures du tableau de bord, simulation des 4 erreurs | |
| **16 déc. – 3 janv.** | Tests, accessibilité, 1 ou 2 fonctionnalités supplémentaires, rapport (UML, architecture, prompts) | Choix et justification du modèle, calcul du pricing, purge planifiée, carnets métacognitifs, support de l'oral |

---

## 12. Livrables (rappel, éliminatoires)

- L'URL de production accessible : `https://rizzbot.82-25-58-90.sslip.io`.
- Le lien GitHub accessible (dépôt public de préférence).
- Le **rapport en PDF** avec **les noms des deux membres**.
- **Un carnet métacognitif par membre.**

---

## 13. Instructions pour Claude Code

1. **Lis ce fichier en entier** avant chaque tâche. En cas de doute sur une exigence, demande plutôt que d'inventer.
2. **Travaille sur une branche `feature/<nom>`**, jamais directement sur `main`. Fais des commits petits et clairs. Termine chaque tâche par une description de PR avec ses **étapes de test**.
3. **N'appelle jamais le modèle depuis le frontend.** Tout passe par `App\Services\Ai\AiClient`, qui journalise chaque appel, applique quota, timeout, retry et simulation, et valide la sortie.
4. **Ne commite jamais de secret** : pas de `.env`, pas de clé. Mets à jour `.env.example` à chaque nouvelle variable.
5. Les tests utilisent **toujours** `AI_DRIVER=fake`, sans aucun appel réseau vers OpenRouter.
6. Avant de déclarer une tâche finie, lance `./vendor/bin/pint --test`, `npm run lint`, `npm run build` et `php artisan test`. Tout doit passer.
7. Toute donnée affichée est **échappée**, sans `v-html` sur du contenu utilisateur ou IA. Toute entrée passe par un **FormRequest**.
8. Toute requête sur une donnée d'un utilisateur passe par une **Policy** ou est filtrée par `auth()->id()`.
9. Toute sortie IA affichée porte le composant `<AiBadge />`.
10. Le code et les commentaires sont en anglais. L'interface est en français.
11. Mets à jour le `README.md` (installation locale, comptes de démo, déploiement) quand c'est pertinent.

### Variables d'environnement attendues

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://rizzbot.82-25-58-90.sslip.io
APP_TIMEZONE=Europe/Brussels

DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=rizzbot
DB_USERNAME=rizzbot
DB_PASSWORD=

AI_DRIVER=openrouter          # openrouter | fake
OPENROUTER_API_KEY=
AI_MODEL=                     # slug OpenRouter du modèle retenu
AI_TIMEOUT=20
AI_MAX_RETRIES=1
AI_DAILY_BUDGET_USD=0.03
AI_TOTAL_BUDGET_USD=0.95       # sous le plafond de 1 € de la clé
AI_EUR_PER_USD=0.92            # affichage du crédit en € sur /admin/costs
AI_PRICE_INPUT_PER_M=         # secours si usage.cost absent
AI_PRICE_OUTPUT_PER_M=
```
