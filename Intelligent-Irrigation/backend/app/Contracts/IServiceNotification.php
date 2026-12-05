<?php

namespace App\Contracts;

use App\Models\Notification;

/**
 * UML interface IServiceNotification (actor « Service de notification »).
 */
interface IServiceNotification
{
    /** UML envoyer(n: Notification): Boolean */
    public function envoyer(Notification $notification): bool;
}
