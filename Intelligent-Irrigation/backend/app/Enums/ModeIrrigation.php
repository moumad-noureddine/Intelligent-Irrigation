<?php

namespace App\Enums;

/** UML enumeration ModeIrrigation. */
enum ModeIrrigation: string
{
    case Manuel = 'MANUEL';
    case Programme = 'PROGRAMME';
    case Automatique = 'AUTOMATIQUE';

    public function label(): string
    {
        return match ($this) {
            self::Manuel => 'Manuel',
            self::Programme => 'Programmé',
            self::Automatique => 'Automatique',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
