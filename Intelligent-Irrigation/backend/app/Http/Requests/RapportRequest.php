<?php

namespace App\Http\Requests;

use App\Enums\FormatRapport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Use case « Générer un rapport ». */
class RapportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'periode_debut' => ['required', 'date', 'before_or_equal:periode_fin'],
            'periode_fin' => ['required', 'date', 'before_or_equal:today'],
            'format' => ['required', Rule::enum(FormatRapport::class)],
            'parcelle_ids' => ['required', 'array', 'min:1'],
            'parcelle_ids.*' => ['integer', 'distinct', Rule::exists('parcelles', 'id')->where('user_id', $this->user()->id)],
        ];
    }

    public function messages(): array
    {
        return ['parcelle_ids.required' => 'Sélectionnez au moins une parcelle.'];
    }
}
