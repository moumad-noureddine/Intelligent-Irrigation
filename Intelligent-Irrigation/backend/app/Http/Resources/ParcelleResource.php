<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Parcelle */
class ParcelleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'localisation' => $this->localisation,
            'superficie' => $this->superficie,
            'type_sol' => $this->type_sol,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'statut' => $this->statut?->value,
            'statut_label' => $this->statut?->label(),
            'description' => $this->description,
            'zones_count' => $this->whenCounted('zones'),
            'cultures_count' => $this->whenCounted('cultures'),
            'zones' => ZoneIrrigationResource::collection($this->whenLoaded('zones')),
            'cultures' => CultureResource::collection($this->whenLoaded('cultures')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
