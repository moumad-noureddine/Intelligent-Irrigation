<?php

namespace App\Policies;

use App\Models\ZoneIrrigation;
use App\Models\User;

/** Only the owner of the plot may access its data. */
class ZoneIrrigationPolicy
{
    public function view(User $user, ZoneIrrigation $zone): bool
    {
        return $zone->parcelle->user_id === $user->id;
    }

    public function update(User $user, ZoneIrrigation $zone): bool
    {
        return $this->view($user, $zone);
    }

    public function delete(User $user, ZoneIrrigation $zone): bool
    {
        return $this->view($user, $zone);
    }
}
