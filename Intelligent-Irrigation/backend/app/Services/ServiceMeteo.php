<?php

namespace App\Services;

use App\Contracts\IServiceMeteo;
use App\Models\Parcelle;
use Illuminate\Support\Collection;

/**
 * Use case « Évaluer la météo »: refreshes and reads the stored forecasts of a plot.
 */
class ServiceMeteo
{
    public function __construct(private readonly IServiceMeteo $fournisseur)
    {
    }

    /** Forecasts of the next 72 h, refreshed when older than the configured TTL. */
    public function previsions(Parcelle $parcelle, bool $forcer = false): Collection
    {
        if ($parcelle->latitude === null || $parcelle->longitude === null) {
            return collect();
        }

        $derniere = $parcelle->previsionsMeteo()->max('updated_at');
        if ($forcer || ! $derniere || now()->diffInMinutes($derniere, true) > config('irrigation.meteo.ttl_minutes')) {
            $this->actualiser($parcelle);
        }

        return $parcelle->previsionsMeteo()
            ->where('date', '>=', now()->subHours(3))
            ->where('date', '<=', now()->addHours(72))
            ->orderBy('date')
            ->get();
    }

    public function actualiser(Parcelle $parcelle): void
    {
        foreach ($this->fournisseur->obtenirPrevisions($parcelle->latitude, $parcelle->longitude) as $p) {
            $parcelle->previsionsMeteo()->updateOrCreate(
                ['date' => $p['date']],
                [...collect($p)->except('date')->all(), 'source' => $this->fournisseur->source()],
            );
        }
        $parcelle->previsionsMeteo()->where('date', '<', now()->subDay())->delete();
    }

    /** Highest rain probability expected in the next $heures hours (null if unknown). */
    public function probabilitePluie(Parcelle $parcelle, int $heures = 24): ?float
    {
        $previsions = $this->previsions($parcelle)->filter(fn ($p) => $p->date->lte(now()->addHours($heures)));

        return $previsions->isEmpty() ? null : (float) $previsions->max('probabilite_pluie');
    }
}
