<?php

namespace App\Models;

use App\Enums\EtatEquipement;
use App\Enums\TypeCapteur;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** UML: Capteur. */
class Capteur extends Model
{
    use HasFactory;

    protected $table = 'capteurs';

    protected $fillable = ['zone_id', 'reference', 'type', 'unite', 'etat', 'date_installation'];

    protected function casts(): array
    {
        return [
            'type' => TypeCapteur::class,
            'etat' => EtatEquipement::class,
            'date_installation' => 'date',
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(ZoneIrrigation::class, 'zone_id');
    }

    /** UML composition « produit » Capteur ◆ Mesure. */
    public function mesures(): HasMany
    {
        return $this->hasMany(Mesure::class);
    }

    public function derniereMesure(): HasOne
    {
        return $this->hasOne(Mesure::class)->latestOfMany('horodatage');
    }

    /** UML operation estEnLigne(). */
    public function estEnLigne(): bool
    {
        return $this->etat === EtatEquipement::Actif;
    }
}
