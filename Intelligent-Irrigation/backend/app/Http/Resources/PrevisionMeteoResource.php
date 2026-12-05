<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\PrevisionMeteo */
class PrevisionMeteoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'date' => $this->date->toIso8601String(),
            'temperature' => $this->temperature,
            'humidite_air' => $this->humidite_air,
            'probabilite_pluie' => $this->probabilite_pluie,
            'precipitation_mm' => $this->precipitation_mm,
            'source' => $this->source,
        ];
    }
}
