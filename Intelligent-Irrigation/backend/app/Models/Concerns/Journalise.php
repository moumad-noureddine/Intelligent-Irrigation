<?php

namespace App\Models\Concerns;

use App\Enums\NiveauGravite;
use App\Models\JournalActivite;
use Illuminate\Database\Eloquent\Model;

/**
 * Writes create/update/delete events of a model to the activity log when an
 * authenticated user performs them (seeders and scheduler are not logged).
 */
trait Journalise
{
    public static function bootJournalise(): void
    {
        $libelle = fn (Model $m) => sprintf('%s « %s » (#%d)', class_basename($m), $m->nom ?? $m->reference ?? $m->id, $m->id);

        static::created(fn (Model $m) => auth()->check() && JournalActivite::enregistrer(static::cleJournal().'.creation', $libelle($m)));
        static::updated(fn (Model $m) => auth()->check() && JournalActivite::enregistrer(static::cleJournal().'.modification', $libelle($m)));
        static::deleted(fn (Model $m) => auth()->check() && JournalActivite::enregistrer(static::cleJournal().'.suppression', $libelle($m), NiveauGravite::Avertissement));
    }

    protected static function cleJournal(): string
    {
        return strtolower(class_basename(static::class));
    }
}
