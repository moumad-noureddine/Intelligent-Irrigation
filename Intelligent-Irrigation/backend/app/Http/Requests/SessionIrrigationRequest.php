<?php

namespace App\Http\Requests;

use App\Models\Parcelle;
use App\Models\ZoneIrrigation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Manual recording of a completed irrigation operation. */
class SessionIrrigationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'electrovanne_id' => ['required', 'integer', Rule::exists('electrovannes', 'id')->where(fn ($q) => $q->whereIn(
                'zone_id',
                ZoneIrrigation::whereIn('parcelle_id', Parcelle::where('user_id', $this->user()->id)->select('id'))->select('id')
            ))],
            'debut' => ['required', 'date', 'before_or_equal:now'],
            'fin' => ['required', 'date', 'after:debut', 'before_or_equal:now'],
            'volume_eau_litres' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
