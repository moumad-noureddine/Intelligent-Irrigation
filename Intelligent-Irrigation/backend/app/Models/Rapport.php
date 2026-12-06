<?php

namespace App\Models;

use App\Enums\FormatRapport;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** UML: Rapport. The file itself is generated on demand (UML exporter()). */
class Rapport extends Model
{
    protected $table = 'rapports';

    protected $fillable = ['user_id', 'periode_debut', 'periode_fin', 'format'];

    protected function casts(): array
    {
        return [
            'periode_debut' => 'date',
            'periode_fin' => 'date',
            'format' => FormatRapport::class,
        ];
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** UML association « couvre » (1..* Parcelle). */
    public function parcelles(): BelongsToMany
    {
        return $this->belongsToMany(Parcelle::class, 'parcelle_rapport');
    }
}
