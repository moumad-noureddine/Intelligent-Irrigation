<?php

namespace App\Models;

use App\Models\Concerns\AppartientAUnAgriculteur;
use App\Models\Concerns\Journalise;
use App\Enums\StatutParcelle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/** UML: Parcelle. */
class Parcelle extends Model
{
    use AppartientAUnAgriculteur, HasFactory, Journalise;

    protected $table = 'parcelles';

    protected $fillable = [
        'nom', 'localisation', 'superficie', 'type_sol', 'latitude', 'longitude', 'statut', 'description',
    ];

    protected function casts(): array
    {
        return [
            'superficie' => 'float',
            'latitude' => 'float',
            'longitude' => 'float',
            'statut' => StatutParcelle::class,
        ];
    }

    public function proprietaire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function zones(): HasMany
    {
        return $this->hasMany(ZoneIrrigation::class);
    }

    public function cultures(): HasMany
    {
        return $this->hasMany(Culture::class);
    }

    /** UML aggregation Parcelle ◇ Capteur, realised through the zones. */
    public function capteurs(): HasManyThrough
    {
        return $this->hasManyThrough(Capteur::class, ZoneIrrigation::class, 'parcelle_id', 'zone_id');
    }

    /** UML aggregation Parcelle ◇ Electrovanne, realised through the zones. */
    public function electrovannes(): HasManyThrough
    {
        return $this->hasManyThrough(Electrovanne::class, ZoneIrrigation::class, 'parcelle_id', 'zone_id');
    }

    /** Restrict the query to the plots owned by the given user. */
    public function scopeAppartenantA(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }

    /** UML composition Parcelle ◆ SeuilIrrigation. */
    public function seuils(): HasMany
    {
        return $this->hasMany(SeuilIrrigation::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    /** UML operation humiditeMoyenne(): Float — mean of the latest soil-moisture readings. */
    public function humiditeMoyenne(): ?float
    {
        $valeurs = $this->capteurs()
            ->where('type', 'HUMIDITE_SOL')
            ->where('etat', 'ACTIF')
            ->with('derniereMesure')
            ->get()
            ->pluck('derniereMesure.valeur')
            ->filter(fn ($v) => $v !== null);

        return $valeurs->isEmpty() ? null : round($valeurs->avg(), 1);
    }

    /** UML association « concerne » Parcelle 1 — 0..* PrevisionMeteo. */
    public function previsionsMeteo(): HasMany
    {
        return $this->hasMany(PrevisionMeteo::class);
    }

    public function proprietaireId(): ?int
    {
        return $this->user_id;
    }
}
