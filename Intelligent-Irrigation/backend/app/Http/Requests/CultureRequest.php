<?php

namespace App\Http\Requests;

use App\Enums\StatutCulture;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validation of a crop. The zone, if any, must belong to the selected plot. */
class CultureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'parcelle_id' => ['required', 'integer', Rule::exists('parcelles', 'id')->where('user_id', $this->user()->id)],
            'zone_id' => ['nullable', 'integer', Rule::exists('zones_irrigation', 'id')->where('parcelle_id', $this->integer('parcelle_id'))],
            'nom' => ['required', 'string', 'max:120'],
            'variete' => ['nullable', 'string', 'max:120'],
            'date_plantation' => ['required', 'date'],
            'date_recolte_prevue' => ['nullable', 'date', 'after:date_plantation'],
            'statut' => ['required', Rule::enum(StatutCulture::class)],
            'besoin_eau_journalier' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return ['zone_id.exists' => 'La zone choisie n’appartient pas à cette parcelle.'];
    }
}
