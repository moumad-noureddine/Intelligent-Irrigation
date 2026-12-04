<?php

namespace Database\Seeders;

use App\Enums\ModeIrrigation;
use App\Enums\StatutSession;
use App\Models\Capteur;
use App\Models\Parcelle;
use App\Models\Programmation;
use App\Models\User;
use App\Models\ZoneIrrigation;
use App\Services\MoteurIrrigation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Thresholds, schedules, 30 days of irrigation history and the alerts
 * produced by the engine for the demo farm. Requires DemoDataSeeder.
 */
class IrrigationDemoSeeder extends Seeder
{
    /** zone name => [days, start time, duration (min), schedule name] */
    private const PROGRAMMES = [
        'Serre A' => [[1, 3, 5], '06:00', 45, 'Arrosage matinal serre A'],
        'Serre B' => [[2, 4, 6], '06:30', 40, 'Arrosage matinal serre B'],
        'Bloc Maroc Late' => [[1, 2, 3, 4, 5, 6, 7], '05:30', 90, 'Goutte-à-goutte quotidien'],
        'Bloc Clémentiniers' => [[1, 4], '07:00', 75, 'Apport bihebdomadaire'],
        'Secteur unique' => [[1, 2, 3, 4, 5, 6, 7], '18:00', 30, 'Aspersion du soir'],
        'Rangs Est' => [[3, 6], '06:00', 120, 'Irrigation oliviers est'],
        'Rangs Ouest' => [[3, 6], '08:30', 120, 'Irrigation oliviers ouest'],
        'Serre unique' => [[1, 3, 5], '07:00', 35, 'Arrosage poivrons'],
    ];

    public function run(MoteurIrrigation $moteur): void
    {
        mt_srand(2027);

        $this->seuils();

        foreach (ZoneIrrigation::with('electrovannes')->get() as $zone) {
            if (! isset(self::PROGRAMMES[$zone->nom]) || $zone->electrovannes->isEmpty()) {
                continue;
            }
            [$jours, $heure, $duree, $nom] = self::PROGRAMMES[$zone->nom];
            $programmation = $zone->programmations()->create([
                'nom' => $nom, 'recurrence' => 'hebdomadaire', 'jours_semaine' => $jours,
                'date_debut' => now()->subDays(45)->toDateString(), 'heure_debut' => $heure,
                'duree_minutes' => $duree, 'actif' => true,
            ]);
            $programmation->electrovannes()->sync($zone->electrovannes->pluck('id'));
            $this->historique($programmation);
        }

        // A one-off schedule tomorrow for the demo farmer.
        $serreA = ZoneIrrigation::where('nom', 'Serre A')->first();
        $ponctuelle = $serreA->programmations()->create([
            'nom' => 'Rinçage après fertigation', 'recurrence' => 'unique',
            'date_debut' => now()->addDay()->toDateString(), 'heure_debut' => '11:00', 'duree_minutes' => 20, 'actif' => true,
        ]);
        $ponctuelle->electrovannes()->sync($serreA->electrovannes->pluck('id'));

        $this->operationsManuelles();

        // Alerts are produced by the real engine from the latest readings.
        foreach (Capteur::with('derniereMesure')->get() as $capteur) {
            if ($capteur->derniereMesure) {
                $moteur->verifierSeuils($capteur->derniereMesure);
            }
        }
    }

    private function seuils(): void
    {
        foreach (Parcelle::all() as $p) {
            $min = str_contains($p->nom, 'Oliveraie') ? 22 : 30;
            $p->seuils()->create(['grandeur' => 'HUMIDITE_SOL', 'valeur_min' => $min, 'valeur_max' => 75, 'actif' => $p->statut->value === 'active']);
            if (str_contains($p->nom, 'Serre')) {
                $p->seuils()->create(['grandeur' => 'TEMPERATURE', 'valeur_min' => 8, 'valeur_max' => 32, 'actif' => true]);
                $p->seuils()->create(['grandeur' => 'HUMIDITE_AIR', 'valeur_min' => 40, 'valeur_max' => 90, 'actif' => true]);
            }
        }
    }

    /** Completed PROGRAMME sessions for the past 30 days (none for the last 2 days of the dry zone). */
    private function historique(Programmation $p): void
    {
        $rows = [];
        $derniere = null;
        $sec = $p->zone->nom === 'Bloc Clémentiniers';

        for ($jour = now()->subDays(30)->startOfDay(); $jour->lte(now()); $jour->addDay()) {
            if (! in_array($jour->dayOfWeekIso, $p->jours(), true)) {
                continue;
            }
            $debut = $jour->copy()->addMinutes($p->minuteDebut());
            if ($debut->gt(now())) {
                break;
            }
            $derniere = $debut->copy();
            if ($sec && $debut->gt(now()->subDays(2))) {
                continue;
            }
            $fin = $debut->copy()->addMinutes($p->duree_minutes);
            $enCours = $fin->gt(now());
            foreach ($p->electrovannes as $vanne) {
                $rows[] = [
                    'electrovanne_id' => $vanne->id,
                    'programmation_id' => $p->id,
                    'debut' => $debut->toDateTimeString(),
                    'fin' => $enCours ? null : $fin->toDateTimeString(),
                    'duree_prevue_minutes' => $p->duree_minutes,
                    'volume_eau_litres' => $enCours ? null : round($vanne->debit_nominal * $p->duree_minutes * mt_rand(95, 105) / 100, 2),
                    'mode' => ModeIrrigation::Programme->value,
                    'statut' => $enCours ? StatutSession::EnCours->value : StatutSession::Terminee->value,
                    'notes' => null,
                    'created_at' => $debut->toDateTimeString(),
                    'updated_at' => ($enCours ? $debut : $fin)->toDateTimeString(),
                ];
                if ($enCours) {
                    $vanne->update(['etat' => 'OUVERTE']);
                }
            }
        }

        DB::table('sessions_irrigation')->insert($rows);
        $p->update(['derniere_execution' => $derniere]);
    }

    private function operationsManuelles(): void
    {
        $vanne = ZoneIrrigation::where('nom', 'Bloc Maroc Late')->first()->electrovannes->first();
        $debut = Carbon::parse('-6 days 16:00');
        $vanne->sessions()->create([
            'debut' => $debut, 'fin' => $debut->copy()->addMinutes(50), 'volume_eau_litres' => round(50 * $vanne->debit_nominal, 2),
            'mode' => ModeIrrigation::Manuel, 'statut' => StatutSession::Terminee, 'notes' => 'Apport complémentaire après coup de chergui.',
        ]);

        $vanne = ZoneIrrigation::where('nom', 'Serre B')->first()->electrovannes->first();
        $debut = Carbon::parse('-3 days 14:10');
        $vanne->sessions()->create([
            'debut' => $debut, 'fin' => $debut->copy()->addMinutes(12), 'volume_eau_litres' => round(12 * $vanne->debit_nominal, 2),
            'mode' => ModeIrrigation::Manuel, 'statut' => StatutSession::Interrompue, 'notes' => 'Arrêt d’urgence : goutteurs colmatés.',
        ]);
    }
}
