<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** UML: Mesure — a value produced by a sensor (simulated or entered manually). */
class Mesure extends Model
{
    protected $table = 'mesures';

    protected $fillable = ['capteur_id', 'valeur', 'horodatage', 'source'];

    protected function casts(): array
    {
        return [
            'valeur' => 'float',
            'horodatage' => 'datetime',
        ];
    }

    public function capteur(): BelongsTo
    {
        return $this->belongsTo(Capteur::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }
}
