<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\SeuilIrrigation */
class SeuilIrrigationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'parcelle_id' => $this->parcelle_id,
            'parcelle' => $this->whenLoaded('parcelle', fn () => ['id' => $this->parcelle->id, 'nom' => $this->parcelle->nom]),
            'grandeur' => $this->grandeur->value,
            'grandeur_label' => $this->grandeur->label(),
            'unite' => $this->grandeur->uniteParDefaut(),
            'valeur_min' => $this->valeur_min,
            'valeur_max' => $this->valeur_max,
            'actif' => $this->actif,
        ];
    }
}
