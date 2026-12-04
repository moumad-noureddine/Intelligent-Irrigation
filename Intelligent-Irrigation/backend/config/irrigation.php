<?php

/*
| Business parameters of the irrigation engine (MoteurIrrigation).
*/
return [
    // Duration (minutes) of an automatic irrigation started by the engine.
    'duree_automatique' => (int) env('IRRIGATION_DUREE_AUTO', 30),

    // A threshold alert is not repeated for the same sensor within this delay (hours)
    // while the previous one is not acknowledged.
    'dedoublonnage_alertes_heures' => (int) env('IRRIGATION_DEDOUBLONNAGE_HEURES', 6),

    // Simulator: soil-moisture gain per hour while a valve of the zone is open (%).
    'simulation_gain_humidite_par_heure' => 8.0,
];
