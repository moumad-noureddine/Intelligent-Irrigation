<?php

namespace App\Http\Requests;

use App\Enums\StatutParcelle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validation of a plot (creation and full update). */
class ParcelleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ownership is checked by ParcellePolicy in the controller
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:120'],
            'localisation' => ['nullable', 'string', 'max:180'],
            'superficie' => ['required', 'numeric', 'gt:0', 'max:10000'],
            'type_sol' => ['required', 'string', 'max:60'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'statut' => ['required', Rule::enum(StatutParcelle::class)],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
