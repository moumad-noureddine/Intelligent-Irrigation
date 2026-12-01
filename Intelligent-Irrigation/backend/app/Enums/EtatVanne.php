<?php

namespace App\Enums;

/** UML enumeration EtatVanne (software state only). */
enum EtatVanne: string
{
    case Ouverte = 'OUVERTE';
    case Fermee = 'FERMEE';
    case EnDefaut = 'EN_DEFAUT';

    public function label(): string
    {
        return match ($this) {
            self::Ouverte => 'Ouverte',
            self::Fermee => 'Fermée',
            self::EnDefaut => 'En défaut',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
