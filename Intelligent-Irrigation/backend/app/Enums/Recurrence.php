<?php

namespace App\Enums;

/** Schedule recurrence (resolves the undefined UML type Jour). */
enum Recurrence: string
{
    case Unique = 'unique';
    case Hebdomadaire = 'hebdomadaire';

    public function label(): string
    {
        return match ($this) {
            self::Unique => 'Une seule fois',
            self::Hebdomadaire => 'Hebdomadaire',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
