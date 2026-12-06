<?php

/*
| Business parameters of the irrigation engine (MoteurIrrigation).
*/
return [
    // First origin of FRONTEND_URL: used to build links sent by e-mail (password reset).
    'frontend_url' => trim(explode(',', (string) env('FRONTEND_URL', 'http://localhost:5173'))[0]),

    // Duration (minutes) of an automatic irrigation started by the engine.
    'duree_automatique' => (int) env('IRRIGATION_DUREE_AUTO', 30),

    // A threshold alert is not repeated for the same sensor within this delay (hours)
    // while the previous one is not acknowledged.
    'dedoublonnage_alertes_heures' => (int) env('IRRIGATION_DEDOUBLONNAGE_HEURES', 6),

    // Automatic irrigation is postponed when rain is likely within 24 h (%).
    'seuil_probabilite_pluie' => (int) env('IRRIGATION_SEUIL_PLUIE', 60),

    // Notify the farmer this many minutes before a scheduled irrigation.
    'rappel_minutes' => (int) env('IRRIGATION_RAPPEL_MINUTES', 60),

    // Weather provider: "simulation" (offline, default) or "open-meteo" (real API, no key).
    'meteo' => [
        'driver' => env('METEO_DRIVER', 'simulation'),
        'ttl_minutes' => (int) env('METEO_TTL_MINUTES', 180),
        'open_meteo_url' => 'https://api.open-meteo.com/v1/forecast',
    ],

    // Simulator: soil-moisture gain per hour while a valve of the zone is open (%).
    'simulation_gain_humidite_par_heure' => 8.0,
];
