# Fiche légale de RizzBot

Devoir de la semaine 6 (« Le droit de votre produit »), groupe Julien et Florentin. Ce n'est pas un avis juridique.

- Page légale en production : <https://rizzbot.82-25-58-90.sslip.io/legal> (onglets `#confidentialite` et `#ia`).
- Lien vers cette page : pied de page de **toutes** les pages, posé dans les mises en page [`AuthSimpleLayout.vue:31`](../resources/js/layouts/auth/AuthSimpleLayout.vue#L31), [`AppSidebarLayout.vue:26`](../resources/js/layouts/app/AppSidebarLayout.vue#L26), [`AppHeaderLayout.vue:22`](../resources/js/layouts/app/AppHeaderLayout.vue#L22) et sur [`Welcome.vue:784`](../resources/js/pages/Welcome.vue#L784).
- Relevé fait le 12 décembre 2026. Mis à jour le 14 décembre avec le socle IA et l'administration. Il couvre ce qui est en ligne **et** ce qui arrive (F1 Rizz du jour, F2 Mon évolution, F3 Opener, onboarding, pricing, admin, appels OpenRouter) : les lignes « à venir » ont chacune leur issue.

## Les cinq questions

| La question | Notre réponse | Notre case dans l'arbre | La preuve |
| --- | --- | --- | --- |
| 1. Qui édite le site ? | Deux étudiants, Julien et Florentin, pour un projet d'école. Pas d'entreprise, pas de TVA, pas de vente. Hébergeur : HOSTKEY B.V. (Pays-Bas), serveur dans l'UE. Les profils et scénarios de démonstration sont fictifs. | Pas une entreprise → **nom et adresse e-mail suffisent** (CDE art. XII.6). | [`config/legal.php`](../config/legal.php), onglet « Mentions légales » [`Legal.vue:72-87`](../resources/js/pages/Legal.vue#L72-L87). Hébergeur : registre RIPE de l'IP 82.25.58.90 (`rdap.db.ripe.net/ip/82.25.58.90` → HOSTKEY B.V.), confirmé par Julien. E-mails de contact : `julien.francis@ifosup.wavre.be` et `florentin.muraille@ifosup.wavre.be` (adresses de l'école), dans [`config/legal.php:12`](../config/legal.php#L12). |
| 2. Que dépose ou lit le site sur l'appareil du visiteur ? | Visiteur non connecté : `rizzbot_session` et `XSRF-TOKEN` (2 h). Connecté avec « Se souvenir de moi » : en plus `remember_web_…` (400 jours). Stockage local `appearance` et `sidebar`, seulement si l'utilisateur change le thème ou replie le menu ; `rizzbot.admin.draft`, seulement si un administrateur écrit sur la page de test de l'IA ; `rizzbot.opener.draft`, la saisie de la page Opener, effacée après un envoi réussi. Aucune requête vers un autre domaine, aucun traceur, aucune police externe. **Retiré :** le cookie `sidebar:state` du starter kit, que le serveur ne lisait jamais. | Le site écrit et lit → tout est **strictement nécessaire** au service demandé → **pas de bannière**, liste dans la page légale. | F12 en navigation privée sur la prod (12/12/2026) : cookies lisibles `XSRF-TOKEN` seul ; Local storage vide ; ressources chargées : uniquement `rizzbot.82-25-58-90.sslip.io`. En-têtes : `curl -sI …/login` → `XSRF-TOKEN` et `rizzbot_session` (`Max-Age=7200; secure; httponly; samesite=lax`). Connexion : test [`LegalPageTest.php`](../tests/Feature/Legal/LegalPageTest.php) (« sets only the cookies listed on the legal page »). Durées : [`config/session.php:35`](../config/session.php#L35), `SessionGuard::$rememberDuration = 576000` minutes. Stockage local : [`AppShell.vue:19`](../resources/js/components/AppShell.vue#L19), [`useAppearance.ts:45`](../resources/js/composables/useAppearance.ts#L45), [`AiSettings.vue`](../resources/js/pages/admin/AiSettings.vue) (brouillon administrateur), [`openers/Index.vue`](../resources/js/pages/openers/Index.vue) (brouillon Opener). Cookie retiré : [`SidebarProvider.vue`](../resources/js/components/ui/sidebar/SidebarProvider.vue). Polices locales : `@fontsource` dans [`app.ts`](../resources/js/app.ts). |
| 3. Quelles données sur des personnes ? | Aujourd'hui : compte (pseudo, e-mail, mot de passe haché), sessions (IP, navigateur), journaux serveur (IP). Profil d'onboarding, dont une **donnée sensible** (à qui l'on veut parler, art. 9) avec consentement explicite. À venir : réponses au Rizz du jour, **profils de matchs collés (données d'un tiers)**, journal des appels IA. Envoi hors UE : OpenRouter (États-Unis). | Données personnelles → tableau des traitements ci-dessous, droits rendus possibles (suppression de compte en un bouton). Une seule donnée sensible, avec consentement explicite. | Colonnes : [`create_users_table.php:16-36`](../database/migrations/0001_01_01_000000_create_users_table.php#L16-L36). Suppression : [`ProfileController.php:46-56`](../app/Http/Controllers/Settings/ProfileController.php#L46-L56) ; sessions en cascade : [`2026_12_12_120000_cascade_sessions_on_user_delete.php:24`](../database/migrations/2026_12_12_120000_cascade_sessions_on_user_delete.php#L24) + test « deleting an account deletes all its sessions ». Rotation des journaux : [`docker-compose.yml:9-10`](../docker-compose.yml#L9-L10) ; nginx du VPS : `/etc/logrotate.d/nginx` → `daily`, `rotate 14`. Reset par e-mail désactivé (D-004) : la table `password_reset_tokens` reste vide. |
| 4. Un modèle parle ou génère ? | Aujourd'hui l'utilisateur converse avec le modèle par l'Opener, et l'administrateur par la page de test ; F1 à venir. L'utilisateur **écrira** au modèle (réponse au Rizz du jour) et recevra des textes générés (score, conseils, accroches). Pas de pratique interdite. Pas de domaine à haut risque : ni recrutement, ni note scolaire, ni crédit ; le score est un jeu d'entraînement. Le texte généré n'est pas publié par nous : l'utilisateur relit et envoie lui-même son accroche. | Q1 non, Q2 non, **Q3 oui → « Vous parlez à une IA » avant le premier message**, Q4 oui → marquage machine posé par le modèle (zone grise, à noter), pas d'étiquette visible obligatoire ; on met quand même « Généré par IA » partout (`AiBadge`, règle §13). | Onglet « Transparence IA » [`Legal.vue:169-189`](../resources/js/pages/Legal.vue#L169-L189). Phrase avant le premier message et « Généré par IA » sur la page de test : [`AiSettings.vue:83`](../resources/js/pages/admin/AiSettings.vue#L83) et [`:95`](../resources/js/pages/admin/AiSettings.vue#L95) ; Opener : [`openers/Index.vue`](../resources/js/pages/openers/Index.vue) et [`openers/Show.vue`](../resources/js/pages/openers/Show.vue) ; écran F1 : [#8](https://github.com/JulienFra/rizzbot/issues/8). Marquage : la doc du modèle n'est pas encore lue, puisque le modèle n'est pas choisi (`AI_MODEL` vide) → [#11](https://github.com/JulienFra/rizzbot/issues/11). Appel au modèle, côté serveur uniquement : [`AiClient.php`](../app/Services/Ai/AiClient.php) et [`OpenRouterProvider.php`](../app/Services/Ai/OpenRouterProvider.php). |
| 5. Le site vend-il en ligne ? | Non. La page pricing est une démonstration : le passage à Premium se fait par l'admin, sans paiement, sans engagement à payer. | L'utilisateur ne paie pas et ne s'engage pas à payer → **rien de plus**. | Aucun prestataire de paiement dans [`composer.json`](../composer.json) ni [`package.json`](../package.json). Mention : [`Legal.vue:83-86`](../resources/js/pages/Legal.vue#L83-L86). La future page pricing doit le dire et n'avoir aucun bouton Payer → [#14](https://github.com/JulienFra/rizzbot/issues/14). |

## Nos traitements

| Pourquoi | Quelles données | Sur quelle base | Combien de temps | Qui les reçoit |
| --- | --- | --- | --- | --- |
| Créer et gérer le compte | Pseudo, e-mail, mot de passe haché, dates | Contrat | Jusqu'à la suppression du compte | HOSTKEY (hébergeur, UE) |
| Garder connecté, sécuriser les connexions | Cookie de session, IP, navigateur (table `sessions`) | Intérêt légitime (sécurité) | 2 h d'inactivité ; 400 jours avec « Se souvenir de moi » ; supprimé avec le compte | HOSTKEY |
| Faire tourner et dépanner le serveur | Journaux : IP, page, date et heure | Intérêt légitime (sécurité) | 14 jours (nginx du VPS) ; conteneurs : 3 × 10 Mo, puis écrasés | HOSTKEY |
| Personnaliser coach et accroches (onboarding) | Nom affiché, âge, centres d'intérêt, humour, bio, objectif | Contrat | Jusqu'à la suppression du compte | HOSTKEY ; OpenRouter (USA, clauses contractuelles types) et le fournisseur du modèle, seulement ce qui sert à la demande |
| Choisir des exercices selon les personnes à qui l'on veut parler (**donnée sensible**, art. 9) | Femmes ou hommes, seulement si l'utilisateur le précise ; date du consentement | **Consentement explicite** ; « Tout le monde » par défaut, sans consentement | Jusqu'au retrait (retour à « Tout le monde ») ou à la suppression du compte | HOSTKEY. Jamais envoyé au modèle |
| *À venir.* Rizz du jour et progression (F1, F2) | Réponses, scores, conseils générés | Contrat | Jusqu'à la suppression du compte | HOSTKEY ; OpenRouter et le fournisseur (réponse + scénario) |
| Opener (F3) : **appel au modèle** | Profil d'un match collé par l'utilisateur (pseudo, plateforme, bio, intérêts) : donnée d'un tiers | Intérêt légitime (aider à écrire, données minimales) | **30 jours**, puis purge automatique ; supprimé avec le compte | HOSTKEY ; OpenRouter et le fournisseur |
| **Journal des appels** (`AiCall`), quotas et budget | Compte, fonction, modèle, jetons, coût, durée, succès ou échec. **Jamais le texte** | Intérêt légitime (maîtrise des coûts, abus) | Supprimé avec le compte, 12 mois au plus | HOSTKEY |

Personnes sans compte : le match dont le profil est collé. Il ne peut pas être prévenu : on collecte donc le minimum (pas de nom complet, photo ni coordonnées), on purge à 30 jours et on le dit sur la page ([#10](https://github.com/JulienFra/rizzbot/issues/10)).

## Ce qu'on change dans l'application

D'abord ce qu'on retire :

- [x] Retirer le cookie `sidebar:state` du starter kit, écrit mais jamais lu (PR de ce devoir).
- [x] Supprimer les sessions (IP, navigateur) en même temps que le compte : clé étrangère en cascade + test (PR de ce devoir).
- [x] Limiter la durée des journaux des conteneurs : rotation 3 × 10 Mo (PR de ce devoir).
- [x] Page `/legal` en trois parties, liée dans le pied de toutes les pages ; bouton « Supprimer mon compte » traduit (PR de ce devoir).
- [x] Renseigner l'e-mail de contact : [#7](https://github.com/JulienFra/rizzbot/issues/7)
- [ ] « Vous parlez à une IA » avant le premier message, `AiBadge` partout : [#8](https://github.com/JulienFra/rizzbot/issues/8)
- [x] Journal `AiCall` sans texte, purgé à 12 mois : [#9](https://github.com/JulienFra/rizzbot/issues/9)
- [x] Profils de matchs et accroches purgés à 30 jours, données minimales envoyées au modèle : [#10](https://github.com/JulienFra/rizzbot/issues/10)
- [ ] OpenRouter sans conservation des requêtes (fait dans le code), marquage à noter au choix du modèle : [#11](https://github.com/JulienFra/rizzbot/issues/11)
- [ ] Cascade sur toutes les futures tables liées au compte + test : [#12](https://github.com/JulienFra/rizzbot/issues/12)
- [x] Inscription réservée aux 18 ans et plus (onboarding) : [#13](https://github.com/JulienFra/rizzbot/issues/13)
- [ ] Page pricing « démo, aucun paiement » : [#14](https://github.com/JulienFra/rizzbot/issues/14)
- [x] Refus mineur ou harcèlement sans rien enregistrer : [#15](https://github.com/JulienFra/rizzbot/issues/15)
- [ ] Bonus : bouton « Télécharger mes données » : [#16](https://github.com/JulienFra/rizzbot/issues/16)

## Les promesses de notre page

| La promesse | Le fichier et la ligne, ou l'issue |
| --- | --- |
| Éditeurs, hébergeur HOSTKEY | [`config/legal.php`](../config/legal.php), [`Legal.vue:73-81`](../resources/js/pages/Legal.vue#L73-L81) |
| Une adresse de contact (une par membre) | [`config/legal.php:12`](../config/legal.php#L12) (remplaçable par `LEGAL_CONTACT_EMAIL`), test [`LegalPageTest.php`](../tests/Feature/Legal/LegalPageTest.php) |
| Aucun paiement, Premium par l'admin | Rien à vendre dans le code ; pricing : [#14](https://github.com/JulienFra/rizzbot/issues/14) |
| Réservé aux 18 ans ou plus | Case à l'inscription [`RegisterRequest.php`](../app/Http/Requests/Auth/RegisterRequest.php), âge ≥ 18 [`SaveDatingProfileRequest.php`](../app/Http/Requests/Onboarding/SaveDatingProfileRequest.php), test [`OnboardingTest.php`](../tests/Feature/Onboarding/OnboardingTest.php) |
| Préférence enregistrée seulement avec consentement, retirable, jamais envoyée à l'IA | [`SaveDatingProfileRequest.php`](../app/Http/Requests/Onboarding/SaveDatingProfileRequest.php), [`OpenerPrompt.php`](../app/Services/Opener/OpenerPrompt.php), test [`OnboardingTest.php`](../tests/Feature/Onboarding/OnboardingTest.php) |
| Aucun traceur, aucun contenu d'un autre site | F12 (ci-dessus) ; [`app.blade.php`](../resources/views/app.blade.php) sans script ni police externe |
| Liste des cookies et stockage local avec durées | [`legal-content.ts`](../resources/js/lib/legal-content.ts) ↔ test [`LegalPageTest.php`](../tests/Feature/Legal/LegalPageTest.php), [`config/session.php:35`](../config/session.php#L35) |
| Sessions supprimées avec le compte | [`2026_12_12_120000_cascade_sessions_on_user_delete.php:24`](../database/migrations/2026_12_12_120000_cascade_sessions_on_user_delete.php#L24) + test |
| Journaux : 14 jours, puis 3 × 10 Mo | `/etc/logrotate.d/nginx` (VPS), [`docker-compose.yml:9-10`](../docker-compose.yml#L9-L10) |
| Modifier pseudo et e-mail dans « Mon profil » | [`settings/Profile.vue:49`](../resources/js/pages/settings/Profile.vue#L49), [`ProfileUpdateRequest.php`](../app/Http/Requests/Settings/ProfileUpdateRequest.php) |
| Bouton « Supprimer mon compte », immédiat et définitif | [`DeleteUser.vue`](../resources/js/components/DeleteUser.vue), [`ProfileController.php:56`](../app/Http/Controllers/Settings/ProfileController.php#L56) ; tables futures : [#12](https://github.com/JulienFra/rizzbot/issues/12) |
| Copie des données sur demande, réponse dans le mois | Par e-mail à l'adresse de contact ([`config/legal.php`](../config/legal.php)) ; bouton : [#16](https://github.com/JulienFra/rizzbot/issues/16) |
| HTTPS, mots de passe hachés, base inaccessible d'Internet | Certbot sur le VPS, HSTS [`docker/nginx/default.conf:17`](../docker/nginx/default.conf#L17) ; [`User.php:59`](../app/Models/User.php#L59) ; `db` sans port publié dans [`docker-compose.yml`](../docker-compose.yml) |
| Fournisseurs qui ne conservent pas les requêtes ; ni e-mail ni identifiant envoyés | [`OpenRouterProvider.php:73`](../app/Services/Ai/OpenRouterProvider.php#L73) (`data_collection: deny`, `zdr`) ; contenu envoyé par l'Opener : [`OpenerPrompt.php`](../app/Services/Opener/OpenerPrompt.php) |
| Transfert USA encadré par les clauses contractuelles types | Politique d'OpenRouter (openrouter.ai/privacy) à relire au choix du modèle : [#11](https://github.com/JulienFra/rizzbot/issues/11) |
| Profils de matchs supprimés après 30 jours | [`MatchProfile.php`](../app/Models/MatchProfile.php), [`console.php`](../routes/console.php), test [`PruningTest.php`](../tests/Feature/Domain/PruningTest.php) ; saisie : [`StoreOpenerRequest.php`](../app/Http/Requests/Opener/StoreOpenerRequest.php) |
| Journal des appels sans texte, 12 mois au plus, supprimé avec le compte | [`create_ai_calls_table.php:16`](../database/migrations/2026_12_12_130500_create_ai_calls_table.php#L16), [`AiCall.php:52`](../app/Models/AiCall.php#L52), [`AiClient.php:116`](../app/Services/Ai/AiClient.php#L116), test [`PruningTest.php`](../tests/Feature/Domain/PruningTest.php) |
| « Généré par IA » sur chaque texte IA ; « tu parles à une IA » avant le premier message | [#8](https://github.com/JulienFra/rizzbot/issues/8) |
| Score total et progression calculés par l'application | Règle §13 du cahier des charges ; code de F1 et F2 à venir (membre A) |
| Refus mineur ou harcèlement, rien enregistré | [`OpenerService.php`](../app/Services/Opener/OpenerService.php), test [`OpenerTest.php`](../tests/Feature/Opener/OpenerTest.php) |

Les fonctions « à venir » sont marquées **bientôt** sur la page. Quand une issue est fermée, on remplace ici l'issue par le fichier et la ligne.

## Nos questions

- **Profil d'un match collé dans Opener.** C'est la donnée d'une personne qui ne sait pas qu'on la traite, et aucun arbre ne couvre ce cas. Choix provisoire : base « intérêt légitime », données minimales, purge à 30 jours, avertissement sur la page (« ne colle jamais le nom complet, les coordonnées ou les photos d'un match »).
- **Marquage machine des textes.** OpenRouter ne dit pas si les modèles marquent leurs sorties. Choix provisoire : on le note, et on affiche « Généré par IA » partout même si ce n'est pas obligatoire pour un texte relu par l'utilisateur.
- **Âge.** Le public visé a 18 à 30 ans. Faut-il une simple déclaration d'âge à l'onboarding, ou plus ? Choix : case « 18 ans ou plus » à l'inscription puis âge déclaré, validés côté serveur, sans date de naissance.
- **Contact.** Quelle adresse publier ? Choix : l'adresse de l'école de chaque membre (`@ifosup.wavre.be`), plutôt qu'une adresse personnelle.
