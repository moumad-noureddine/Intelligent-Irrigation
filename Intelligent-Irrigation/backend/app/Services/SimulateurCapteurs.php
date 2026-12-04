<?php

namespace App\Services;

use App\Enums\EtatEquipement;
use App\Enums\TypeCapteur;
use App\Models\Capteur;
use App\Models\Mesure;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Software simulation of IoT sensors (actor « Capteurs IoT »).
 *
 * No physical sensor is connected to this project: values are generated from
 * the previous reading, a day/night cycle, random noise and the irrigation
 * sessions currently running in the zone. Every generated reading is stored
 * with source = 'simulation'.
 */
class SimulateurCapteurs
{
    public function __construct(private readonly MoteurIrrigation $moteur)
    {
    }

    /**
     * Use case « Collecter les mesures »: one reading for every active sensor
     * (optionally only those of one user), then threshold verification.
     *
     * @return array{mesures: Collection<int, Mesure>, alertes: int}
     */
    public function collecter(?User $user = null, ?Carbon $instant = null): array
    {
        $capteurs = Capteur::query()
            ->where('etat', EtatEquipement::Actif->value)
            ->when($user, fn ($q) => $q->appartenantA($user))
            ->with(['derniereMesure', 'zone.electrovannes.sessionEnCours', 'zone.parcelle'])
            ->get();

        $alertes = 0;
        $mesures = $capteurs->map(function (Capteur $capteur) use ($instant, &$alertes) {
            $mesure = $this->mesurer($capteur, $instant);
            if ($this->moteur->verifierSeuils($mesure)) {
                $alertes++;
            }

            return $mesure;
        });

        return ['mesures' => $mesures, 'alertes' => $alertes];
    }

    /** UML Capteur.lireMesure(): Mesure — simulated. */
    public function mesurer(Capteur $capteur, ?Carbon $instant = null): Mesure
    {
        $instant ??= now();

        return $capteur->mesures()->create([
            'valeur' => $this->valeur($capteur, $instant),
            'horodatage' => $instant,
            'source' => 'simulation',
        ]);
    }

    private function valeur(Capteur $capteur, Carbon $t): float
    {
        $precedente = $capteur->derniereMesure;
        $heures = $precedente ? min(6, max(0.25, $precedente->horodatage->diffInMinutes($t, true) / 60)) : 1;
        $diurne = sin(((int) $t->format('G') + (int) $t->format('i') / 60 - 9) / 24 * 2 * M_PI); // max ~15:00
        $vannesOuvertes = $capteur->zone->electrovannes->filter(fn ($v) => $v->sessionEnCours !== null);
        $bruit = fn (float $amplitude) => mt_rand(-100, 100) / 100 * $amplitude;

        $valeur = match ($capteur->type) {
            TypeCapteur::HumiditeSol => ($precedente?->valeur ?? 45)
                - (0.4 + 0.6 * max(0, $diurne)) * $heures
                + ($vannesOuvertes->isNotEmpty() ? config('irrigation.simulation_gain_humidite_par_heure') * $heures : 0)
                + $bruit(0.3),
            TypeCapteur::Temperature => 19 + 8 * $diurne + $bruit(1.0),
            TypeCapteur::HumiditeAir => 62 - 18 * $diurne + $bruit(3.0),
            TypeCapteur::Debit => $vannesOuvertes->sum('debit_nominal') * (1 + $bruit(0.03)),
            TypeCapteur::Pluviometre => mt_rand(1, 100) <= 3 ? mt_rand(2, 40) / 10 : 0,
        };

        return round(match ($capteur->type) {
            TypeCapteur::HumiditeSol => min(90, max(10, $valeur)),
            TypeCapteur::HumiditeAir => min(100, max(5, $valeur)),
            default => max($capteur->type === TypeCapteur::Temperature ? -10 : 0, $valeur),
        }, 2);
    }
}
