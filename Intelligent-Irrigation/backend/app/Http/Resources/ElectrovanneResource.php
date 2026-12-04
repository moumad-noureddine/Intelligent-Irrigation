<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Electrovanne */
class ElectrovanneResource extends JsonResource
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
            'reference' => $this->reference,
            'debit_nominal' => $this->debit_nominal,
            'etat' => $this->etat->value,
            'etat_label' => $this->etat->label(),
            'session_en_cours' => new SessionIrrigationResource($this->whenLoaded('sessionEnCours')),
        ];
    }
}
