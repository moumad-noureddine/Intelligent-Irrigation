<?php

namespace App\Models;

use App\Models\Concerns\AppartientAUnAgriculteur;
use App\Models\Concerns\Journalise;
use App\Enums\StatutCulture;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Crop grown on a plot (promotion of the UML attribute Parcelle.culture). */
class Culture extends Model
{
    use AppartientAUnAgriculteur, HasFactory, Journalise;

    protected $table = 'cultures';

    protected $fillable = [
        'parcelle_id', 'zone_id', 'nom', 'variete', 'date_plantation', 'date_recolte_prevue',
        'statut', 'besoin_eau_journalier', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'date_plantation' => 'date',
            'date_recolte_prevue' => 'date',
            'statut' => StatutCulture::class,
            'besoin_eau_journalier' => 'float',
        ];
    }

    public function parcelle(): BelongsTo
    {
        return $this->belongsTo(Parcelle::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(ZoneIrrigation::class, 'zone_id');
    }

    /** Restrict the query to crops of plots owned by the given user. */
    public function scopeAppartenantA(Builder $query, User $user): Builder
    {
        return $query->whereHas('parcelle', fn (Builder $q) => $q->where('user_id', $user->id));
    }

    public function proprietaireId(): ?int
    {
        return $this->parcelle?->user_id;
    }
}
