<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Use case « Commander une vanne » (manual start). */
class OuvrirVanneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'duree_minutes' => ['nullable', 'integer', 'between:1,480'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
