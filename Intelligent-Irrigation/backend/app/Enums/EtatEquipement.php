<?php

namespace App\Enums;

/** UML enumeration EtatEquipement. */
enum EtatEquipement: string
{
    case Actif = 'ACTIF';
    case HorsLigne = 'HORS_LIGNE';
    case EnMaintenance = 'EN_MAINTENANCE';
    case EnDefaut = 'EN_DEFAUT';

    public function label(): string
    {
        return match ($this) {
            self::Actif => 'Actif',
            self::HorsLigne => 'Hors ligne',
            self::EnMaintenance => 'En maintenance',
            self::EnDefaut => 'En défaut',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
