<?php

namespace App\Http\Requests;

use App\Enums\TypeCapteur;
use App\Http\Requests\Concerns\RestreintAuProprietaire;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Use case « Configurer les seuils ». */
class SeuilIrrigationRequest extends FormRequest
{
    use RestreintAuProprietaire;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'parcelle_id' => ['required', 'integer', $this->parcelleDuProprietaire()],
            'grandeur' => [
                'required', Rule::enum(TypeCapteur::class),
                Rule::unique('seuils_irrigation')->where('parcelle_id', $this->integer('parcelle_id'))->ignore($this->route('seuil')),
            ],
            'valeur_min' => ['required', 'numeric'],
            'valeur_max' => ['required', 'numeric', 'gt:valeur_min'],
            'actif' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'grandeur.unique' => 'Un seuil existe déjà pour cette grandeur sur cette parcelle.',
            'valeur_max.gt' => 'La valeur maximale doit être supérieure à la valeur minimale.',
        ];
    }
}
