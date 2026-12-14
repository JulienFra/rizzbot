<?php

/*
| Data shown on the legal page (/legal). See docs/fiche-legale.md.
| School project, not a company: name and e-mail are enough (CDE art. XII.6).
*/

return [
    'editors' => env('LEGAL_EDITORS', 'Julien et Florentin, étudiants en 5IDEV'),
    'contact_email' => env('LEGAL_CONTACT_EMAIL') ?: 'florentintest123@gmail.com',
    'school' => env('LEGAL_SCHOOL', 'projet d\'étudiants de l\'IFOSUP (Projet d\'intégration de développement, 5IDEV)'),
    'host' => env('LEGAL_HOST', 'HOSTKEY B.V. (Pays-Bas), serveur situé dans l\'Union européenne'),
    'last_update' => '2026-12-14',
];
