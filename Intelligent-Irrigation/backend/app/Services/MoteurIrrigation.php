<?php

namespace App\Services;

use App\Enums\EtatEquipement;
use App\Enums\EtatVanne;
use App\Enums\ModeIrrigation;
use App\Enums\NiveauGravite;
use App\Enums\StatutSession;
use App\Enums\TypeAlerte;
use App\Enums\TypeCapteur;
use App\Exceptions\IrrigationException;
use App\Models\Alerte;
use App\Models\Electrovanne;
use App\Models\Mesure;
use App\Models\Parcelle;
use App\Models\Programmation;
use App\Models\SessionIrrigation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * UML «control» MoteurIrrigation.
 *
 * Applies the irrigation business rules. Opening/closing a valve only changes
 * its state in the database: no physical pump or valve is driven.
 */
class MoteurIrrigation
{
    /**
     * UML executerCycle(): one pass of the engine, run every minute by the
     * Laravel scheduler (actor « Planificateur ») or on demand.
     *
     * @return array{terminees:int, programmees:int, automatiques:int}
     */
    public function executerCycle(?Carbon $now = null): array
    {
        $now ??= now();

        return [
            'terminees' => $this->terminerSessionsEchues($now),
            'programmees' => $this->executerProgrammations($now),
            'automatiques' => $this->irrigationAutomatique(),
        ];
    }

    /**
     * UML evaluerParcelle(p): Boolean — true when at least one active
     * soil-moisture sensor of the plot reads below the plot threshold.
     * (Zones are irrigated separately, so a plot-wide mean would hide a dry zone.)
     */
    public function evaluerParcelle(Parcelle $parcelle): bool
    {
        return $this->zonesSeches($parcelle)->isNotEmpty();
    }

    /** Zones of the plot whose latest soil-moisture reading is below the active threshold. */
    public function zonesSeches(Parcelle $parcelle): Collection
    {
        $seuil = $parcelle->seuils()->where('grandeur', TypeCapteur::HumiditeSol->value)->where('actif', true)->first();
        if (! $seuil) {
            return collect();
        }

        return $parcelle->zones()->with(['capteurs.derniereMesure', 'electrovannes'])->get()
            ->filter(fn ($zone) => $zone->capteurs->contains(fn ($c) => $c->type === TypeCapteur::HumiditeSol
                && $c->etat === EtatEquipement::Actif
                && $c->derniereMesure
                && $c->derniereMesure->valeur < $seuil->valeur_min))
            ->values();
    }

    /** UML declencherIrrigation(): opens a valve and starts a session. */
    public function declencherIrrigation(
        Electrovanne $vanne,
        ModeIrrigation $mode,
        ?int $dureeMinutes = null,
        ?Programmation $programmation = null,
        ?string $notes = null,
    ): SessionIrrigation {
        if ($vanne->etat === EtatVanne::EnDefaut) {
            throw new IrrigationException("L'électrovanne {$vanne->reference} est en défaut et ne peut pas être ouverte.");
        }
        if ($vanne->sessions()->enCours()->exists()) {
            throw new IrrigationException("Une irrigation est déjà en cours sur l'électrovanne {$vanne->reference}.");
        }

        return DB::transaction(function () use ($vanne, $mode, $dureeMinutes, $programmation, $notes) {
            $vanne->update(['etat' => EtatVanne::Ouverte]);

            return $vanne->sessions()->create([
                'programmation_id' => $programmation?->id,
                'debut' => now()->startOfSecond(), // DATETIME columns store whole seconds
                'duree_prevue_minutes' => $dureeMinutes,
                'mode' => $mode,
                'statut' => StatutSession::EnCours,
                'notes' => $notes,
            ]);
        });
    }

    /** UML arreterIrrigation(s): closes the valve and computes the water volume. */
    public function arreterIrrigation(
        SessionIrrigation $session,
        StatutSession $statut = StatutSession::Terminee,
        ?float $volumeLitres = null,
        ?Carbon $fin = null,
    ): SessionIrrigation {
        if (! $session->estEnCours()) {
            throw new IrrigationException("Cette session d'irrigation est déjà clôturée.");
        }

        return DB::transaction(function () use ($session, $statut, $volumeLitres, $fin) {
            $fin ??= now()->startOfSecond();
            $minutes = max(0, $session->debut->diffInSeconds($fin, true) / 60);
            $vanne = $session->electrovanne;

            $session->update([
                'fin' => $fin,
                'statut' => $statut,
                // volume = nominal flow (L/min) x duration (min) unless measured
                'volume_eau_litres' => $volumeLitres ?? round($vanne->debit_nominal * $minutes, 2),
            ]);
            $vanne->update(['etat' => EtatVanne::Fermee]);

            return $session->refresh();
        });
    }

    /**
     * UML verifierSeuils(m): Alerte[0..1] — creates an alert when a reading
     * leaves the active threshold of its plot (use case « Recevoir des alertes »
     * extending « Collecter les mesures » [seuil dépassé]).
     */
    public function verifierSeuils(Mesure $mesure): ?Alerte
    {
        $capteur = $mesure->capteur->loadMissing('zone.parcelle');
        $parcelle = $capteur->zone->parcelle;
        $seuil = $parcelle->seuils()->where('grandeur', $capteur->type->value)->where('actif', true)->first();

        if (! $seuil || ! $seuil->estDepasse($mesure)) {
            return null;
        }

        $dejaSignalee = Alerte::where('parcelle_id', $parcelle->id)
            ->where('type', TypeAlerte::SeuilDepasse->value)
            ->where('acquittee', false)
            ->where('created_at', '>=', now()->subHours(config('irrigation.dedoublonnage_alertes_heures')))
            ->whereHas('mesure', fn ($q) => $q->where('capteur_id', $capteur->id))
            ->exists();

        if ($dejaSignalee) {
            return null;
        }

        $bas = $mesure->valeur < $seuil->valeur_min;
        $ecart = $bas ? $seuil->valeur_min - $mesure->valeur : $mesure->valeur - $seuil->valeur_max;
        $largeur = max(1, $seuil->valeur_max - $seuil->valeur_min);

        return Alerte::create([
            'parcelle_id' => $parcelle->id,
            'mesure_id' => $mesure->id,
            'type' => TypeAlerte::SeuilDepasse,
            'gravite' => $ecart > 0.25 * $largeur ? NiveauGravite::Critique : NiveauGravite::Avertissement,
            'message' => sprintf(
                '%s %s sur %s (%s) : %s %s %s seuil %s %s %s.',
                $capteur->type->label(),
                $bas ? 'trop basse' : 'trop élevée',
                $capteur->zone->nom,
                $capteur->reference,
                number_format($mesure->valeur, 1, ',', ' '),
                $capteur->unite,
                $bas ? '<' : '>',
                $bas ? 'min' : 'max',
                number_format($bas ? $seuil->valeur_min : $seuil->valeur_max, 1, ',', ' '),
                $capteur->unite,
            ),
        ]);
    }

    /** Closes sessions whose planned duration has elapsed. */
    public function terminerSessionsEchues(Carbon $now): int
    {
        $count = 0;
        SessionIrrigation::enCours()->whereNotNull('duree_prevue_minutes')->with('electrovanne')->get()
            ->each(function (SessionIrrigation $s) use ($now, &$count) {
                $finPrevue = $s->debut->copy()->addMinutes($s->duree_prevue_minutes);
                if ($finPrevue->lte($now)) {
                    $this->arreterIrrigation($s, StatutSession::Terminee, null, $finPrevue);
                    $count++;
                }
            });

        return $count;
    }

    /** Starts the sessions of the schedules that are due at $now. */
    public function executerProgrammations(Carbon $now): int
    {
        $count = 0;
        Programmation::where('actif', true)->with('electrovannes')->get()
            ->each(function (Programmation $p) use ($now, &$count) {
                $occurrence = $p->prochaineExecution($now->copy()->subMinutes($p->duree_minutes));
                if (! $occurrence || $occurrence->gt($now) || ($p->derniere_execution && $p->derniere_execution->gte($occurrence))) {
                    return;
                }

                $restant = $p->duree_minutes - (int) $occurrence->diffInMinutes($now, true);
                foreach ($p->electrovannes as $vanne) {
                    try {
                        $this->declencherIrrigation($vanne, ModeIrrigation::Programme, max(1, $restant), $p);
                        $count++;
                    } catch (IrrigationException) {
                        // valve busy or faulty: skipped, the other valves still run
                    }
                }
                $p->update(['derniere_execution' => $occurrence]);
            });

        return $count;
    }

    /** Use case « Irrigation automatique »: irrigate the dry zones of plots with an active threshold. */
    public function irrigationAutomatique(): int
    {
        $count = 0;
        Parcelle::whereHas('seuils', fn ($q) => $q->where('grandeur', TypeCapteur::HumiditeSol->value)->where('actif', true))
            ->get()
            ->each(function (Parcelle $p) use (&$count) {
                foreach ($this->zonesSeches($p) as $zone) {
                    foreach ($zone->electrovannes as $vanne) {
                        try {
                            $this->declencherIrrigation($vanne, ModeIrrigation::Automatique, config('irrigation.duree_automatique'), null, 'Déclenchée par le moteur : humidité du sol sous le seuil.');
                            $count++;
                        } catch (IrrigationException) {
                            // already irrigating or faulty
                        }
                    }
                }
            });

        return $count;
    }
}
