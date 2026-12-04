<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\RestreintAuProprietaire;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Use case « Gérer les électrovannes ». The state OUVERTE can only be reached
 * through an irrigation session (« Commander une vanne »).
 */
class ElectrovanneRequest extends FormRequest
{
    use RestreintAuProprietaire;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'zone_id' => ['required', 'integer', $this->zoneDuProprietaire()],
            'reference' => ['required', 'string', 'max:50', Rule::unique('electrovannes', 'reference')->ignore($this->route('electrovanne'))],
            'debit_nominal' => ['required', 'numeric', 'gt:0', 'max:5000'],
            'etat' => ['required', Rule::in(['FERMEE', 'EN_DEFAUT'])],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $vanne = $this->route('electrovanne');
            if ($vanne && $vanne->sessions()->enCours()->exists()) {
                $validator->errors()->add('etat', 'Arrêtez l’irrigation en cours avant de modifier cette électrovanne.');
            }
        }];
    }
}
