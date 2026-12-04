<?php

namespace App\Enums;

/** UML enumeration TypeAlerte (+ IRRIGATION_PROGRAMMEE / IRRIGATION_TERMINEE, documented extension). */
enum TypeAlerte: string
{
    case SeuilDepasse = 'SEUIL_DEPASSE';
    case CapteurHorsLigne = 'CAPTEUR_HORS_LIGNE';
    case VanneEnDefaut = 'VANNE_EN_DEFAUT';
    case FuiteDetectee = 'FUITE_DETECTEE';
    case IrrigationProgrammee = 'IRRIGATION_PROGRAMMEE';
    case IrrigationTerminee = 'IRRIGATION_TERMINEE';

    public function label(): string
    {
        return match ($this) {
            self::SeuilDepasse => 'Seuil dépassé',
            self::CapteurHorsLigne => 'Capteur hors ligne',
            self::VanneEnDefaut => 'Vanne en défaut',
            self::FuiteDetectee => 'Fuite détectée',
            self::IrrigationProgrammee => 'Irrigation programmée',
            self::IrrigationTerminee => 'Irrigation terminée',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
