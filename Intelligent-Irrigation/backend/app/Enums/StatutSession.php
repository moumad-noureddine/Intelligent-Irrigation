<?php

namespace App\Enums;

/** UML enumeration StatutSession. */
enum StatutSession: string
{
    case EnCours = 'EN_COURS';
    case Terminee = 'TERMINEE';
    case Interrompue = 'INTERROMPUE';
    case Echec = 'ECHEC';

    public function label(): string
    {
        return match ($this) {
            self::EnCours => 'En cours',
            self::Terminee => 'Terminée',
            self::Interrompue => 'Interrompue',
            self::Echec => 'Échec',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
