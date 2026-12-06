<?php

namespace App\Models;

use App\Enums\NiveauGravite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** UML: JournalActivite — audit trail consulted by administrators. */
class JournalActivite extends Model
{
    protected $table = 'journal_activites';

    protected $fillable = ['user_id', 'action', 'niveau', 'details', 'ip'];

    protected function casts(): array
    {
        return ['niveau' => NiveauGravite::class];
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Records an entry for the current (or given) user. */
    public static function enregistrer(string $action, ?string $details = null, NiveauGravite $niveau = NiveauGravite::Info, ?User $user = null): self
    {
        return static::create([
            'user_id' => $user?->id ?? auth()->id(),
            'action' => $action,
            'niveau' => $niveau,
            'details' => $details,
            'ip' => app()->runningInConsole() ? null : request()->ip(),
        ]);
    }
}
