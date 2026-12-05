<?php

use App\Services\MoteurIrrigation;
use App\Services\SimulateurCapteurs;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
| Console commands of the irrigation domain and their schedule.
| Run the scheduler with:  php artisan schedule:work
*/

Artisan::command('capteurs:simuler', function (SimulateurCapteurs $simulateur) {
    $resultat = $simulateur->collecter();
    $this->info(sprintf('%d mesure(s) simulée(s), %d alerte(s) créée(s).', $resultat['mesures']->count(), $resultat['alertes']));
})->purpose('Génère une mesure simulée pour chaque capteur actif (aucun capteur physique).');

Artisan::command('irrigation:cycle', function (MoteurIrrigation $moteur) {
    $r = $moteur->executerCycle();
    $this->info("Sessions terminées : {$r['terminees']} · programmées démarrées : {$r['programmees']} · automatiques : {$r['automatiques']} · rappels : {$r['rappels']}");
})->purpose("Exécute un cycle du moteur d'irrigation (programmations, fin de sessions, irrigation automatique).");

Schedule::command('capteurs:simuler')->everyFifteenMinutes()->withoutOverlapping();
Schedule::command('irrigation:cycle')->everyMinute()->withoutOverlapping();

Artisan::command('demo:seed-si-vide', function () {
    if (\App\Models\User::query()->exists()) {
        $this->info('Base déjà initialisée : données de démonstration non rechargées.');

        return;
    }
    $this->call('db:seed', ['--force' => true]);
})->purpose('Charge les données de démonstration uniquement si la base est vide (utilisé par Docker).');
