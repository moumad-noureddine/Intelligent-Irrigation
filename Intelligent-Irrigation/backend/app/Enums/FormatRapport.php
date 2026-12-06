<?php

namespace App\Enums;

/** UML enumeration FormatRapport. */
enum FormatRapport: string
{
    case Pdf = 'PDF';
    case Csv = 'CSV';

    public function label(): string
    {
        return match ($this) {
            self::Pdf => 'PDF',
            self::Csv => 'CSV',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
