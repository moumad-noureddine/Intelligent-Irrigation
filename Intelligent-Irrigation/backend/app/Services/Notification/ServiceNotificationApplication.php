<?php

namespace App\Services\Notification;

use App\Contracts\IServiceNotification;
use App\Models\Notification;

/**
 * In-app delivery (canal PUSH): the notification is stored and displayed by
 * the React front-end. E-mail and SMS channels are not implemented.
 */
class ServiceNotificationApplication implements IServiceNotification
{
    public function envoyer(Notification $notification): bool
    {
        $notification->update(['envoyee' => true, 'date_envoi' => now()]);

        return true;
    }
}
