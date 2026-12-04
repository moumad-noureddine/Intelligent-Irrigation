<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\ZoneIrrigation */
class ZoneIrrigationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'parcelle_id' => $this->parcelle_id,
            'parcelle' => $this->whenLoaded('parcelle', fn () => ['id' => $this->parcelle->id, 'nom' => $this->parcelle->nom]),
            'nom' => $this->nom,
            'superficie' => $this->superficie,
            'type_irrigation' => $this->type_irrigation?->value,
            'type_irrigation_label' => $this->type_irrigation?->label(),
            'description' => $this->description,
            'capteurs_count' => $this->whenCounted('capteurs'),
            'electrovannes_count' => $this->whenCounted('electrovannes'),
            'cultures_count' => $this->whenCounted('cultures'),
            'capteurs' => CapteurResource::collection($this->whenLoaded('capteurs')),
            'electrovannes' => ElectrovanneResource::collection($this->whenLoaded('electrovannes')),
            'programmations' => ProgrammationResource::collection($this->whenLoaded('programmations')),
            'cultures' => CultureResource::collection($this->whenLoaded('cultures')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
