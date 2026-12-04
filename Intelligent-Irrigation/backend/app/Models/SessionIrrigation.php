<?php

namespace App\Models;

use App\Enums\ModeIrrigation;
use App\Enums\StatutSession;
use App\Models\Concerns\AppartientAUnAgriculteur;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** UML: SessionIrrigation — one irrigation operation on one valve. */
class SessionIrrigation extends Model
{
    use AppartientAUnAgriculteur;

    protected $table = 'sessions_irrigation';

    protected $fillable = [
        'electrovanne_id', 'programmation_id', 'debut', 'fin', 'duree_prevue_minutes',
        'volume_eau_litres', 'mode', 'statut', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'debut' => 'datetime',
            'fin' => 'datetime',
            'duree_prevue_minutes' => 'integer',
            'volume_eau_litres' => 'float',
            'mode' => ModeIrrigation::class,
            'statut' => StatutSession::class,
        ];
    }

    public function electrovanne(): BelongsTo
    {
        return $this->belongsTo(Electrovanne::class);
    }

    public function programmation(): BelongsTo
    {
        return $this->belongsTo(Programmation::class);
    }

    /** UML operation dureeMinutes(): Integer (derived, not stored). */
    public function dureeMinutes(): int
    {
        return (int) round($this->debut->diffInMinutes($this->fin ?? now(), true));
    }

    public function estEnCours(): bool
    {
        return $this->statut === StatutSession::EnCours;
    }

    public function scopeEnCours(Builder $query): Builder
    {
        return $query->where('statut', StatutSession::EnCours->value);
    }

    public function scopeAppartenantA(Builder $query, User $user): Builder
    {
        return $query->whereHas('electrovanne.zone.parcelle', fn (Builder $q) => $q->where('user_id', $user->id));
    }

    public function proprietaireId(): ?int
    {
        return $this->electrovanne?->zone?->parcelle?->user_id;
    }
}
