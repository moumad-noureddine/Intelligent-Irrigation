<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Manual entry of a reading (source = 'manuelle'). */
class MesureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'valeur' => ['required', 'numeric', 'between:-50,10000'],
            'horodatage' => ['nullable', 'date', 'before_or_equal:now'],
        ];
    }
}
