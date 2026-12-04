<?php

namespace App\Http\Requests;

use App\Enums\Recurrence;
use App\Http\Requests\Concerns\RestreintAuProprietaire;
use App\Models\Programmation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** Use case « Programmer l'irrigation ». */
class ProgrammationRequest extends FormRequest
{
    use RestreintAuProprietaire;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unique = $this->input('recurrence') === Recurrence::Unique->value;

        return [
            'zone_id' => ['required', 'integer', $this->zoneDuProprietaire()],
            'nom' => ['required', 'string', 'max:120'],
            'recurrence' => ['required', Rule::enum(Recurrence::class)],
            'jours_semaine' => [Rule::requiredIf(! $unique), 'nullable', 'array', 'min:1'],
            'jours_semaine.*' => ['integer', 'between:1,7', 'distinct'],
            'date_debut' => ['required', 'date', ...($unique && ! $this->route('programmation') ? ['after_or_equal:today'] : [])],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'duree_minutes' => ['required', 'integer', 'between:1,480'],
            'volume_cible_litres' => ['nullable', 'numeric', 'gt:0'],
            'actif' => ['boolean'],
            'electrovanne_ids' => ['required', 'array', 'min:1'],
            'electrovanne_ids.*' => ['integer', 'distinct', Rule::exists('electrovannes', 'id')->where('zone_id', $this->integer('zone_id'))],
        ];
    }

    public function messages(): array
    {
        return [
            'jours_semaine.required' => 'Choisissez au moins un jour pour une programmation hebdomadaire.',
            'electrovanne_ids.required' => 'Sélectionnez au moins une électrovanne de la zone.',
            'electrovanne_ids.*.exists' => 'Une électrovanne sélectionnée n’appartient pas à cette zone.',
        ];
    }

    /** Business rule: no overlap with another active schedule of the same zone. */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty() || ! $this->boolean('actif', true)) {
                return;
            }

            $candidate = new Programmation($this->attributs());
            $conflit = Programmation::where('zone_id', $candidate->zone_id)
                ->where('actif', true)
                ->when($this->route('programmation'), fn ($q, $p) => $q->whereKeyNot($p->id))
                ->get()
                ->first(fn (Programmation $p) => $candidate->chevauche($p));

            if ($conflit) {
                $validator->errors()->add('heure_debut', sprintf(
                    'Chevauchement avec la programmation « %s » (%s–%s).',
                    $conflit->nom, substr($conflit->heure_debut, 0, 5), $conflit->heureFin()
                ));
            }
        }];
    }

    /** Validated attributes of the schedule (without the valve list). */
    public function attributs(): array
    {
        $data = collect($this->validated())->except('electrovanne_ids')->all();
        if ($data['recurrence'] === Recurrence::Unique->value) {
            $data['jours_semaine'] = null;
            $data['date_fin'] = null;
        }
        $data['actif'] ??= true;

        return $data;
    }
}
