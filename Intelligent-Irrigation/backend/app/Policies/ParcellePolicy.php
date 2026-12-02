<?php

namespace App\Policies;

use App\Models\Parcelle;
use App\Models\User;

/** Only the owner of the plot may access its data. */
class ParcellePolicy
{
    public function view(User $user, Parcelle $parcelle): bool
    {
        return $parcelle->user_id === $user->id;
    }

    public function update(User $user, Parcelle $parcelle): bool
    {
        return $this->view($user, $parcelle);
    }

    public function delete(User $user, Parcelle $parcelle): bool
    {
        return $this->view($user, $parcelle);
    }
}
