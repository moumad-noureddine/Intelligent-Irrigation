<?php

namespace App\Models\Concerns;

use App\Models\User;

/**
 * Every agricultural resource ultimately belongs to the owner of a plot.
 * Models using this trait implement proprietaireId() and get appartientA().
 */
trait AppartientAUnAgriculteur
{
    abstract public function proprietaireId(): ?int;

    public function appartientA(User $user): bool
    {
        return $this->proprietaireId() === $user->id;
    }
}
