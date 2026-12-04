<?php

namespace App\Enums;

/** UML enumeration NiveauGravite. */
enum NiveauGravite: string
{
    case Info = 'INFO';
    case Avertissement = 'AVERTISSEMENT';
    case Critique = 'CRITIQUE';

    public function label(): string
    {
        return match ($this) {
            self::Info => 'Information',
            self::Avertissement => 'Avertissement',
            self::Critique => 'Critique',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
