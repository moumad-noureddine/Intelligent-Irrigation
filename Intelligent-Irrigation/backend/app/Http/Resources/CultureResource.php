<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Culture */
class CultureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'parcelle_id' => $this->parcelle_id,
            'zone_id' => $this->zone_id,
            'parcelle' => $this->whenLoaded('parcelle', fn () => ['id' => $this->parcelle->id, 'nom' => $this->parcelle->nom]),
            'zone' => $this->whenLoaded('zone', fn () => $this->zone ? ['id' => $this->zone->id, 'nom' => $this->zone->nom] : null),
            'nom' => $this->nom,
            'variete' => $this->variete,
            'date_plantation' => $this->date_plantation?->toDateString(),
            'date_recolte_prevue' => $this->date_recolte_prevue?->toDateString(),
            'statut' => $this->statut?->value,
            'statut_label' => $this->statut?->label(),
            'besoin_eau_journalier' => $this->besoin_eau_journalier,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
