<?php

namespace App\Models;

use App\Models\Concerns\AppartientAUnAgriculteur;
use App\Models\Concerns\Journalise;
use App\Enums\EtatVanne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** UML: Electrovanne — its state is managed by software only. */
class Electrovanne extends Model
{
    use AppartientAUnAgriculteur, HasFactory, Journalise;

    protected $table = 'electrovannes';

    protected $fillable = ['zone_id', 'reference', 'debit_nominal', 'etat'];

    protected function casts(): array
    {
        return [
            'debit_nominal' => 'float',
            'etat' => EtatVanne::class,
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(ZoneIrrigation::class, 'zone_id');
    }

    /** Restrict the query to valves of plots owned by the given user. */
    public function scopeAppartenantA(Builder $query, User $user): Builder
    {
        return $query->whereHas('zone.parcelle', fn (Builder $q) => $q->where('user_id', $user->id));
    }

    /** UML association « actionnée lors de » (1 — 0..*). */
    public function sessions(): HasMany
    {
        return $this->hasMany(SessionIrrigation::class);
    }

    public function sessionEnCours(): HasOne
    {
        return $this->hasOne(SessionIrrigation::class)->where('statut', 'EN_COURS')->latestOfMany('debut');
    }

    public function programmations(): BelongsToMany
    {
        return $this->belongsToMany(Programmation::class, 'electrovanne_programmation');
    }

    public function proprietaireId(): ?int
    {
        return $this->zone?->parcelle?->user_id;
    }
}
