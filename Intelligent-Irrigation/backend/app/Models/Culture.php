<?php

namespace App\Models;

use App\Enums\StatutCulture;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Crop grown on a plot (promotion of the UML attribute Parcelle.culture). */
class Culture extends Model
{
    use HasFactory;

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
}
