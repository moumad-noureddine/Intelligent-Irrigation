<?php

namespace App\Models;

use App\Enums\NiveauGravite;
use App\Enums\TypeAlerte;
use App\Models\Concerns\AppartientAUnAgriculteur;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** UML: Alerte. */
class Alerte extends Model
{
    use AppartientAUnAgriculteur;

    protected $table = 'alertes';

    protected $fillable = ['parcelle_id', 'mesure_id', 'type', 'gravite', 'message', 'acquittee'];

    protected function casts(): array
    {
        return [
            'type' => TypeAlerte::class,
            'gravite' => NiveauGravite::class,
            'acquittee' => 'boolean',
        ];
    }

    public function parcelle(): BelongsTo
    {
        return $this->belongsTo(Parcelle::class);
    }

    /** UML association « déclenchée par » (0..1 Mesure). */
    public function mesure(): BelongsTo
    {
        return $this->belongsTo(Mesure::class);
    }

    /** UML operation acquitter(). */
    public function acquitter(): void
    {
        $this->update(['acquittee' => true]);
    }

    public function scopeAppartenantA(Builder $query, User $user): Builder
    {
        return $query->whereHas('parcelle', fn (Builder $q) => $q->where('user_id', $user->id));
    }

    /** UML composition Alerte ◆ Notification. */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function proprietaireId(): ?int
    {
        return $this->parcelle?->user_id;
    }
}
