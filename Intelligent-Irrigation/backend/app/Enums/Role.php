<?php

namespace App\Enums;

/** Discriminator of the Utilisateur hierarchy (UML: Agriculteur, Administrateur). */
enum Role: string
{
    case Agriculteur = 'agriculteur';
    case Administrateur = 'administrateur';

    public function label(): string
    {
        return match ($this) {
            self::Agriculteur => 'Agriculteur',
            self::Administrateur => 'Administrateur',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
