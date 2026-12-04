<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Capteur */
class CapteurResource extends JsonResource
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
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'unite' => $this->unite,
            'etat' => $this->etat->value,
            'etat_label' => $this->etat->label(),
            'en_ligne' => $this->estEnLigne(),
            'date_installation' => $this->date_installation?->toDateString(),
            'derniere_mesure' => new MesureResource($this->whenLoaded('derniereMesure')),
            'mesures_count' => $this->whenCounted('mesures'),
        ];
    }
}
