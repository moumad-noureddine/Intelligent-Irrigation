<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\User */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'nom_complet' => $this->nom_complet,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'role' => $this->role?->value,
            'actif' => $this->actif,
            'nom_exploitation' => $this->nom_exploitation,
            'adresse' => $this->adresse,
            'niveau_acces' => $this->niveau_acces,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
