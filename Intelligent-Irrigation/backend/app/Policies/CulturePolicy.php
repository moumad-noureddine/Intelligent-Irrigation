<?php

namespace App\Policies;

use App\Models\Culture;
use App\Models\User;

/** Only the owner of the plot may access its data. */
class CulturePolicy
{
    public function view(User $user, Culture $culture): bool
    {
        return $culture->parcelle->user_id === $user->id;
    }

    public function update(User $user, Culture $culture): bool
    {
        return $this->view($user, $culture);
    }

    public function delete(User $user, Culture $culture): bool
    {
        return $this->view($user, $culture);
    }
}
