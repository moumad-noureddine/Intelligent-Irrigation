<?php

namespace App\Models;

use App\Enums\EtatVanne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** UML: Electrovanne — its state is managed by software only. */
class Electrovanne extends Model
{
    use HasFactory;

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
}
