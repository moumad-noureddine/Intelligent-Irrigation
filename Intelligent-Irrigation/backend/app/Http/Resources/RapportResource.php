<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Rapport */
class RapportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'periode_debut' => $this->periode_debut->toDateString(),
            'periode_fin' => $this->periode_fin->toDateString(),
            'format' => $this->format->value,
            'parcelles' => $this->whenLoaded('parcelles', fn () => $this->parcelles->map(fn ($p) => ['id' => $p->id, 'nom' => $p->nom])),
            'date_generation' => $this->created_at?->toIso8601String(),
        ];
    }
}
