<?php

namespace App\Models;

use App\Enums\Recurrence;
use App\Models\Concerns\AppartientAUnAgriculteur;
use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/** UML: Programmation — irrigation schedule of a zone. */
class Programmation extends Model
{
    use AppartientAUnAgriculteur, Journalise;

    protected $table = 'programmations';

    protected $fillable = [
        'zone_id', 'nom', 'recurrence', 'jours_semaine', 'date_debut', 'date_fin', 'heure_debut',
        'duree_minutes', 'volume_cible_litres', 'actif', 'derniere_execution', 'dernier_rappel',
    ];

    protected function casts(): array
    {
        return [
            'recurrence' => Recurrence::class,
            'jours_semaine' => 'array',
            'date_debut' => 'date',
            'date_fin' => 'date',
            'duree_minutes' => 'integer',
            'volume_cible_litres' => 'float',
            'actif' => 'boolean',
            'derniere_execution' => 'datetime',
            'dernier_rappel' => 'datetime',
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(ZoneIrrigation::class, 'zone_id');
    }

    /** UML association « pilote » (0..* — 1..*). */
    public function electrovannes(): BelongsToMany
    {
        return $this->belongsToMany(Electrovanne::class, 'electrovanne_programmation');
    }

    /** UML association « déclenche » (0..1 — 0..*). */
    public function sessions(): HasMany
    {
        return $this->hasMany(SessionIrrigation::class);
    }

    /** Weekdays (ISO 1..7) on which the schedule runs. */
    public function jours(): array
    {
        return $this->recurrence === Recurrence::Unique
            ? [$this->date_debut->dayOfWeekIso]
            : array_map('intval', $this->jours_semaine ?? []);
    }

    public function dateFinEffective(): ?Carbon
    {
        return $this->recurrence === Recurrence::Unique ? $this->date_debut->copy() : $this->date_fin?->copy();
    }

    /** Start time (minutes since midnight). */
    public function minuteDebut(): int
    {
        [$h, $m] = array_map('intval', explode(':', $this->heure_debut));

        return $h * 60 + $m;
    }

    /** UML operation prochaineExecution(): DateTime — next start at or after $from. */
    public function prochaineExecution(?Carbon $from = null): ?Carbon
    {
        if (! $this->actif) {
            return null;
        }

        $from = ($from ?? now())->copy();
        $fin = $this->dateFinEffective();
        $jour = $this->date_debut->copy()->max($from->copy()->startOfDay());

        for ($i = 0; $i < 8; $i++, $jour->addDay()) {
            if ($fin && $jour->gt($fin->copy()->endOfDay())) {
                return null;
            }
            if (! in_array($jour->dayOfWeekIso, $this->jours(), true)) {
                continue;
            }
            $debut = $jour->copy()->startOfDay()->addMinutes($this->minuteDebut());
            if ($debut->gte($from)) {
                return $debut;
            }
        }

        return null;
    }

    /**
     * Business rule: two active schedules of the same zone must not overlap
     * (common weekday, overlapping date ranges and overlapping time windows).
     */
    public function chevauche(Programmation $autre): bool
    {
        if (! array_intersect($this->jours(), $autre->jours())) {
            return false;
        }

        $finA = $this->dateFinEffective();
        $finB = $autre->dateFinEffective();
        if (($finA && $finA->lt($autre->date_debut)) || ($finB && $finB->lt($this->date_debut))) {
            return false;
        }

        $a = $this->minuteDebut();
        $b = $autre->minuteDebut();

        return $a < $b + $autre->duree_minutes && $b < $a + $this->duree_minutes;
    }

    public function heureFin(): string
    {
        $fin = $this->minuteDebut() + $this->duree_minutes;

        return sprintf('%02d:%02d', intdiv($fin, 60) % 24, $fin % 60);
    }

    public function scopeAppartenantA(Builder $query, User $user): Builder
    {
        return $query->whereHas('zone.parcelle', fn (Builder $q) => $q->where('user_id', $user->id));
    }

    public function proprietaireId(): ?int
    {
        return $this->zone?->parcelle?->user_id;
    }
}
