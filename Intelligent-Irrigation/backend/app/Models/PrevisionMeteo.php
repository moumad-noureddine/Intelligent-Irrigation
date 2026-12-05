<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** UML: PrevisionMeteo. */
class PrevisionMeteo extends Model
{
    protected $table = 'previsions_meteo';

    protected $fillable = ['parcelle_id', 'date', 'temperature', 'humidite_air', 'probabilite_pluie', 'precipitation_mm', 'source'];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
            'temperature' => 'float',
            'humidite_air' => 'float',
            'probabilite_pluie' => 'float',
            'precipitation_mm' => 'float',
        ];
    }

    public function parcelle(): BelongsTo
    {
        return $this->belongsTo(Parcelle::class);
    }
}
