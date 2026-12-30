<?php

/*
| Data shown on the legal page (/legal). See docs/fiche-legale.md.
| School project, not a company: name and e-mail are enough (CDE art. XII.6).
*/

return [
    'editors' => env('LEGAL_EDITORS', 'Julien et Florentin, étudiants en 5IDEV'),
    // One address per group member (school addresses). LEGAL_CONTACT_EMAIL can replace
    // them: several addresses separated by commas.
    'contact_emails' => array_values(array_filter(array_map('trim', explode(',',
        env('LEGAL_CONTACT_EMAIL') ?: 'julien.francis@ifosup.wavre.be,florentin.muraille@ifosup.wavre.be'
    )))),
    'school' => env('LEGAL_SCHOOL', 'projet d\'étudiants de l\'IFOSUP (Projet d\'intégration de développement, 5IDEV)'),
    'host' => env('LEGAL_HOST', 'HOSTKEY B.V. (Pays-Bas), serveur situé dans l\'Union européenne'),
    'last_update' => '2026-12-14',
];
