<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Mesure */
class MesureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'capteur_id' => $this->capteur_id,
            'valeur' => $this->valeur,
            'horodatage' => $this->horodatage->toIso8601String(),
            'source' => $this->source,
        ];
    }
}
