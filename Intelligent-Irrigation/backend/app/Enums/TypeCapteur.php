<?php

namespace App\Enums;

/** UML enumeration TypeCapteur (+ HUMIDITE_AIR, documented extension). */
enum TypeCapteur: string
{
    case HumiditeSol = 'HUMIDITE_SOL';
    case Temperature = 'TEMPERATURE';
    case HumiditeAir = 'HUMIDITE_AIR';
    case Debit = 'DEBIT';
    case Pluviometre = 'PLUVIOMETRE';

    public function label(): string
    {
        return match ($this) {
            self::HumiditeSol => 'Humidité du sol',
            self::Temperature => 'Température',
            self::HumiditeAir => "Humidité de l'air",
            self::Debit => 'Débit',
            self::Pluviometre => 'Pluviomètre',
        };
    }

    /** Default measurement unit for each sensor type. */
    public function uniteParDefaut(): string
    {
        return match ($this) {
            self::HumiditeSol, self::HumiditeAir => '%',
            self::Temperature => '°C',
            self::Debit => 'L/min',
            self::Pluviometre => 'mm',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
