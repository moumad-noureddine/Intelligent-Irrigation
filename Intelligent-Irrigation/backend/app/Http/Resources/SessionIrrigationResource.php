<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\SessionIrrigation */
class SessionIrrigationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $vanne = $this->relationLoaded('electrovanne') ? $this->electrovanne : null;
        $zone = $vanne?->relationLoaded('zone') ? $vanne->zone : null;

        return [
            'id' => $this->id,
            'electrovanne_id' => $this->electrovanne_id,
            'electrovanne' => $vanne ? ['id' => $vanne->id, 'reference' => $vanne->reference, 'debit_nominal' => $vanne->debit_nominal] : null,
            'zone' => $zone ? ['id' => $zone->id, 'nom' => $zone->nom] : null,
            'parcelle' => $zone?->relationLoaded('parcelle') ? ['id' => $zone->parcelle->id, 'nom' => $zone->parcelle->nom] : null,
            'programmation' => $this->whenLoaded('programmation', fn () => $this->programmation ? ['id' => $this->programmation->id, 'nom' => $this->programmation->nom] : null),
            'debut' => $this->debut->toIso8601String(),
            'fin' => $this->fin?->toIso8601String(),
            'duree_prevue_minutes' => $this->duree_prevue_minutes,
            'duree_minutes' => $this->dureeMinutes(),
            'volume_eau_litres' => $this->volume_eau_litres,
            'mode' => $this->mode->value,
            'mode_label' => $this->mode->label(),
            'statut' => $this->statut->value,
            'statut_label' => $this->statut->label(),
            'notes' => $this->notes,
        ];
    }
}
