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
            'capteurs' => $this->whenLoaded('capteurs', fn () => $this->capteurs->map(fn ($c) => [
                'id' => $c->id, 'reference' => $c->reference, 'type' => $c->type->value,
                'type_label' => $c->type->label(), 'unite' => $c->unite, 'etat' => $c->etat->value,
            ])),
            'electrovannes' => $this->whenLoaded('electrovannes', fn () => $this->electrovannes->map(fn ($v) => [
                'id' => $v->id, 'reference' => $v->reference, 'debit_nominal' => $v->debit_nominal, 'etat' => $v->etat->value,
            ])),
            'cultures' => CultureResource::collection($this->whenLoaded('cultures')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
