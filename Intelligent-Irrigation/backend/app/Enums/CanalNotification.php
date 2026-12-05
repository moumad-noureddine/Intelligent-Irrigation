<?php

namespace App\Enums;

/** UML enumeration CanalNotification (PUSH = in-app notification). */
enum CanalNotification: string
{
    case Email = 'EMAIL';
    case Sms = 'SMS';
    case Push = 'PUSH';

    public function label(): string
    {
        return match ($this) {
            self::Email => 'E-mail',
            self::Sms => 'SMS',
            self::Push => "Notification dans l'application",
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
