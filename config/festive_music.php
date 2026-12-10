<?php

/*
 * Musique d'ambiance jouée à la visite du site pendant une période festive
 * (fête de l'Indépendance 2026). Après la date `until`, plus rien n'est chargé.
 */
return [
    'file'     => 'audio/tanya-pananki.mp3',
    'title'    => 'Tanya – Pananki',
    'until'    => env('FESTIVE_MUSIC_UNTIL', '2026-12-12 23:59:59'),
    'timezone' => 'Africa/Ouagadougou',
    // Volume de 0 à 1 : bas, pour accompagner la visite sans gêner
    'volume'   => 0.2,
];
