<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\JournalActivite */
class JournalActiviteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'horodatage' => $this->created_at->toIso8601String(),
            'action' => $this->action,
            'niveau' => $this->niveau->value,
            'niveau_label' => $this->niveau->label(),
            'details' => $this->details,
            'ip' => $this->ip,
            'utilisateur' => $this->whenLoaded('utilisateur', fn () => $this->utilisateur
                ? ['id' => $this->utilisateur->id, 'nom_complet' => $this->utilisateur->nom_complet, 'email' => $this->utilisateur->email]
                : null),
        ];
    }
}
