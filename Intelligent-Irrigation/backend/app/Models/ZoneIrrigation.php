<?php

namespace App\Models;

use App\Models\Concerns\AppartientAUnAgriculteur;
use App\Models\Concerns\Journalise;
use App\Enums\TypeIrrigation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Irrigation zone (sector of a plot) — documented extension of the UML model. */
class ZoneIrrigation extends Model
{
    use AppartientAUnAgriculteur, HasFactory, Journalise;

    protected $table = 'zones_irrigation';

    protected $fillable = ['parcelle_id', 'nom', 'superficie', 'type_irrigation', 'description'];

    protected function casts(): array
    {
        return [
            'superficie' => 'float',
            'type_irrigation' => TypeIrrigation::class,
        ];
    }

    public function parcelle(): BelongsTo
    {
        return $this->belongsTo(Parcelle::class);
    }

    public function capteurs(): HasMany
    {
        return $this->hasMany(Capteur::class, 'zone_id');
    }

    public function electrovannes(): HasMany
    {
        return $this->hasMany(Electrovanne::class, 'zone_id');
    }

    public function cultures(): HasMany
    {
        return $this->hasMany(Culture::class, 'zone_id');
    }

    /** Restrict the query to zones of plots owned by the given user. */
    public function scopeAppartenantA(Builder $query, User $user): Builder
    {
        return $query->whereHas('parcelle', fn (Builder $q) => $q->where('user_id', $user->id));
    }

    public function programmations(): HasMany
    {
        return $this->hasMany(Programmation::class, 'zone_id');
    }

    public function proprietaireId(): ?int
    {
        return $this->parcelle?->user_id;
    }
}
