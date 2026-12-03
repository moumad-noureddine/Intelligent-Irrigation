<?php

namespace App\Http\Requests;

use App\Enums\TypeIrrigation;
use App\Models\Parcelle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** Validation of an irrigation zone. The parent plot must belong to the user. */
class ZoneIrrigationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'parcelle_id' => ['required', 'integer', Rule::exists('parcelles', 'id')->where('user_id', $this->user()->id)],
            'nom' => ['required', 'string', 'max:120'],
            'superficie' => ['nullable', 'numeric', 'gt:0', 'max:10000'],
            'type_irrigation' => ['required', Rule::enum(TypeIrrigation::class)],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** Business rule: the zones of a plot cannot exceed the plot surface. */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty() || ! $this->filled('superficie')) {
                return;
            }
            $parcelle = Parcelle::find($this->integer('parcelle_id'));
            $autres = $parcelle->zones()
                ->when($this->route('zone'), fn ($q, $zone) => $q->whereKeyNot($zone->id))
                ->sum('superficie');

            if ($autres + (float) $this->input('superficie') > $parcelle->superficie + 0.001) {
                $validator->errors()->add('superficie', sprintf(
                    'La surface cumulée des zones (%.2f ha) dépasserait celle de la parcelle (%.2f ha).',
                    $autres + (float) $this->input('superficie'), $parcelle->superficie
                ));
            }
        }];
    }
}
