<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Alerte */
class AlerteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'parcelle' => $this->whenLoaded('parcelle', fn () => ['id' => $this->parcelle->id, 'nom' => $this->parcelle->nom]),
            'mesure' => new MesureResource($this->whenLoaded('mesure')),
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'gravite' => $this->gravite->value,
            'gravite_label' => $this->gravite->label(),
            'message' => $this->message,
            'acquittee' => $this->acquittee,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
