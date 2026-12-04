<?php

namespace App\Http\Requests;

use App\Enums\EtatEquipement;
use App\Enums\TypeCapteur;
use App\Http\Requests\Concerns\RestreintAuProprietaire;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Use case « Gérer les capteurs ». */
class CapteurRequest extends FormRequest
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
            'reference' => ['required', 'string', 'max:50', Rule::unique('capteurs', 'reference')->ignore($this->route('capteur'))],
            'type' => ['required', Rule::enum(TypeCapteur::class)],
            'unite' => ['nullable', 'string', 'max:20'],
            'etat' => ['required', Rule::enum(EtatEquipement::class)],
            'date_installation' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }

    /** Default unit derived from the sensor type. */
    public function donnees(): array
    {
        $data = $this->validated();
        $data['unite'] = ($data['unite'] ?? null) ?: TypeCapteur::from($data['type'])->uniteParDefaut();

        return $data;
    }
}
