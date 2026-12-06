<?php

namespace App\Models;

use App\Enums\TypeCapteur;
use App\Models\Concerns\AppartientAUnAgriculteur;
use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** UML: SeuilIrrigation — acceptable range of a quantity for a plot. */
class SeuilIrrigation extends Model
{
    use AppartientAUnAgriculteur, Journalise;

    protected $table = 'seuils_irrigation';

    protected $fillable = ['parcelle_id', 'grandeur', 'valeur_min', 'valeur_max', 'actif'];

    protected function casts(): array
    {
        return [
            'grandeur' => TypeCapteur::class,
            'valeur_min' => 'float',
            'valeur_max' => 'float',
            'actif' => 'boolean',
        ];
    }

    public function parcelle(): BelongsTo
    {
        return $this->belongsTo(Parcelle::class);
    }

    /** UML operation estDepasse(m: Mesure): Boolean. */
    public function estDepasse(Mesure $mesure): bool
    {
        return $mesure->valeur < $this->valeur_min || $mesure->valeur > $this->valeur_max;
    }

    public function scopeAppartenantA(Builder $query, User $user): Builder
    {
        return $query->whereHas('parcelle', fn (Builder $q) => $q->where('user_id', $user->id));
    }

    public function proprietaireId(): ?int
    {
        return $this->parcelle?->user_id;
    }
}
