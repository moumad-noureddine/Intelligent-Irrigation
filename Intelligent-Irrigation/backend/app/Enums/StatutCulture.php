<?php

namespace App\Enums;

/** Crop lifecycle status (project extension). */
enum StatutCulture: string
{
    case Planifiee = 'planifiee';
    case EnCroissance = 'en_croissance';
    case Recoltee = 'recoltee';
    case Abandonnee = 'abandonnee';

    public function label(): string
    {
        return match ($this) {
            self::Planifiee => 'Planifiée',
            self::EnCroissance => 'En croissance',
            self::Recoltee => 'Récoltée',
            self::Abandonnee => 'Abandonnée',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
