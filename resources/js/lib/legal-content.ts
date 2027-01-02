// Content of the legal page (/legal). Every promise here must match the code:
// see docs/fiche-legale.md, section "Les promesses de notre page".

export interface Processing {
    why: string;
    data: string;
    basis: string;
    duration: string;
    recipients: string;
    upcoming?: boolean;
}

export const processings: Processing[] = [
    {
        why: 'Créer et gérer ton compte',
        data: 'Pseudo, adresse e-mail, mot de passe (haché), dates de création et de modification',
        basis: 'Contrat (nécessaire pour te fournir le service)',
        duration: "Jusqu'à la suppression de ton compte",
        recipients: "L'hébergeur",
    },
    {
        why: 'Te garder connecté et sécuriser les connexions',
        data: 'Cookie de session, adresse IP, navigateur utilisé',
        basis: 'Intérêt légitime (sécurité du service)',
        duration: "2 heures d'inactivité ; jusqu'à 400 jours si tu coches « Se souvenir de moi » ; supprimé avec ton compte",
        recipients: "L'hébergeur",
    },
    {
        why: 'Faire tourner et dépanner le serveur',
        data: 'Journaux techniques : adresse IP, page demandée, date et heure',
        basis: 'Intérêt légitime (sécurité et bon fonctionnement)',
        duration:
            '14 jours pour le serveur web d’entrée ; les autres journaux sont écrasés automatiquement (3 fichiers de 10 Mo au plus par service)',
        recipients: "L'hébergeur",
    },
    {
        why: 'Personnaliser tes conseils et tes accroches (profil rempli à l’inscription)',
        data: "Nom affiché, âge, centres d'intérêt, style d'humour, courte bio, objectif",
        basis: 'Contrat',
        duration: "Jusqu'à la suppression de ton compte",
        recipients: "L'hébergeur ; OpenRouter et le fournisseur du modèle (seulement ce qui sert à la demande)",
    },
    {
        why: 'Choisir des exercices avec les personnes à qui tu veux parler',
        data: 'Femmes ou hommes, seulement si tu le précises. Ce choix peut révéler ton orientation sexuelle (donnée sensible)',
        basis: 'Ton consentement explicite (RGPD, art. 9), que tu retires en revenant à « Tout le monde »',
        duration: "Jusqu'au retrait de ton consentement ou à la suppression de ton compte",
        recipients: "L'hébergeur. Jamais envoyé à l'IA",
    },
    {
        why: 'Noter tes réponses au « Rizz du jour » et suivre ta progression',
        data: 'Tes réponses, les scores, les conseils et les exemples générés',
        basis: 'Contrat',
        duration: "Jusqu'à la suppression de ton compte",
        recipients: "L'hébergeur ; OpenRouter et le fournisseur du modèle (ta réponse et le scénario)",
    },
    {
        why: 'Proposer des premiers messages (« Opener »)',
        data: "Profil d'un match que tu colles : pseudo, plateforme, bio, centres d'intérêt, réponses du profil (données d'une autre personne)",
        basis: 'Intérêt légitime (t’aider à écrire, avec un minimum de données)',
        duration: '30 jours, puis suppression automatique avec les accroches',
        recipients: "L'hébergeur ; OpenRouter et le fournisseur du modèle",
    },
    {
        why: 'Maîtriser les coûts de l’IA et appliquer les quotas',
        data: 'Journal des appels : ton compte, la fonction utilisée, le modèle, le nombre de jetons, le coût, la durée, le succès ou l’échec. Jamais le texte envoyé',
        basis: 'Intérêt légitime (maîtrise des coûts, protection contre les abus)',
        duration: "Jusqu'à la suppression de ton compte, et 12 mois au plus",
        recipients: "L'hébergeur",
    },
];

export interface StoredItem {
    name: string;
    kind: string;
    purpose: string;
    duration: string;
}

export const storedItems: StoredItem[] = [
    { name: 'rizzbot_session', kind: 'Cookie', purpose: 'Te garder connecté', duration: "2 heures d'inactivité" },
    { name: 'XSRF-TOKEN', kind: 'Cookie', purpose: 'Protéger les formulaires contre les requêtes falsifiées', duration: "2 heures d'inactivité" },
    {
        name: 'remember_web_…',
        kind: 'Cookie',
        purpose: 'Rester connecté, seulement si tu coches « Se souvenir de moi »',
        duration: '400 jours, ou jusqu’à la déconnexion',
    },
    {
        name: 'appearance',
        kind: 'Stockage local',
        purpose: 'Retenir le thème clair ou sombre, seulement si tu le choisis',
        duration: 'Jusqu’à ce que tu le changes',
    },
    {
        name: 'sidebar',
        kind: 'Stockage local',
        purpose: 'Retenir si le menu est ouvert ou replié, seulement si tu le changes',
        duration: 'Jusqu’à ce que tu le changes',
    },
    {
        name: 'rizzbot.admin.draft.…',
        kind: 'Stockage local',
        purpose: 'Garder le message en cours de l’administrateur sur la page de test de l’IA',
        duration: 'Jusqu’à ce que le champ soit vidé, ou la déconnexion',
    },
    {
        name: 'rizzbot.training.draft.…',
        kind: 'Stockage local',
        purpose: 'Garder ta réponse au « Rizz du jour » si l’envoi échoue',
        duration: 'Jusqu’à un envoi réussi ou la déconnexion',
    },
    {
        name: 'rizzbot.improve.draft.…',
        kind: 'Stockage local',
        purpose: 'Garder ta réponse sur la page « S’améliorer » si l’envoi échoue',
        duration: 'Jusqu’à un envoi réussi ou la déconnexion',
    },
    {
        name: 'rizzbot.opener.draft.…',
        kind: 'Stockage local',
        purpose: 'Garder ta saisie sur la page « Opener » si l’envoi échoue',
        duration: 'Jusqu’à un envoi réussi ou la déconnexion',
    },
];
