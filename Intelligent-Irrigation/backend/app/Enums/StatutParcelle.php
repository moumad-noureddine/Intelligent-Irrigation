<?php

namespace App\Enums;

/** Operating status of a plot (project extension). */
enum StatutParcelle: string
{
    case Active = 'active';
    case EnJachere = 'en_jachere';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::EnJachere => 'En jachère',
            self::Inactive => 'Inactive',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
