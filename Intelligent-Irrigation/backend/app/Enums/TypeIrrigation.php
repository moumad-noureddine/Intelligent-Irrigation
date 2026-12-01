<?php

namespace App\Enums;

/** Irrigation technique of a zone (project extension). */
enum TypeIrrigation: string
{
    case GoutteAGoutte = 'goutte_a_goutte';
    case Aspersion = 'aspersion';
    case Pivot = 'pivot';
    case Gravitaire = 'gravitaire';

    public function label(): string
    {
        return match ($this) {
            self::GoutteAGoutte => 'Goutte-à-goutte',
            self::Aspersion => 'Aspersion',
            self::Pivot => 'Pivot',
            self::Gravitaire => 'Gravitaire',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
