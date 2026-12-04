<?php

namespace App\Http\Requests\Concerns;

use App\Models\Parcelle;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rule;

/** Validation helpers ensuring referenced records belong to the current user. */
trait RestreintAuProprietaire
{
    protected function zoneDuProprietaire(): Exists
    {
        return Rule::exists('zones_irrigation', 'id')
            ->where(fn ($q) => $q->whereIn('parcelle_id', Parcelle::where('user_id', $this->user()->id)->select('id')));
    }

    protected function parcelleDuProprietaire(): Exists
    {
        return Rule::exists('parcelles', 'id')->where('user_id', $this->user()->id);
    }
}
