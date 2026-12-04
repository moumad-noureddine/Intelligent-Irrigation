<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Programmation */
class ProgrammationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'zone_id' => $this->zone_id,
            'zone' => $this->whenLoaded('zone', fn () => [
                'id' => $this->zone->id,
                'nom' => $this->zone->nom,
                'parcelle' => $this->zone->relationLoaded('parcelle') ? ['id' => $this->zone->parcelle->id, 'nom' => $this->zone->parcelle->nom] : null,
            ]),
            'nom' => $this->nom,
            'recurrence' => $this->recurrence->value,
            'recurrence_label' => $this->recurrence->label(),
            'jours_semaine' => $this->jours(),
            'date_debut' => $this->date_debut->toDateString(),
            'date_fin' => $this->dateFinEffective()?->toDateString(),
            'heure_debut' => substr($this->heure_debut, 0, 5),
            'heure_fin' => $this->heureFin(),
            'duree_minutes' => $this->duree_minutes,
            'volume_cible_litres' => $this->volume_cible_litres,
            'actif' => $this->actif,
            'prochaine_execution' => $this->prochaineExecution()?->toIso8601String(),
            'derniere_execution' => $this->derniere_execution?->toIso8601String(),
            'electrovannes' => $this->whenLoaded('electrovannes', fn () => $this->electrovannes->map(fn ($v) => [
                'id' => $v->id, 'reference' => $v->reference, 'debit_nominal' => $v->debit_nominal,
            ])),
            'volume_estime_litres' => $this->whenLoaded('electrovannes', fn () => round($this->electrovannes->sum('debit_nominal') * $this->duree_minutes, 2)),
        ];
    }
}
