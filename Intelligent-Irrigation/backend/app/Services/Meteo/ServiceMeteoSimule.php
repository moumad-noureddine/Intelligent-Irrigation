<?php

namespace App\Services\Meteo;

use App\Contracts\IServiceMeteo;
use Illuminate\Support\Carbon;

/**
 * Offline weather provider (default). Produces plausible 3-hourly forecasts
 * for the next 3 days, deterministic per location and day so that repeated
 * calls are stable. These are NOT real forecasts.
 */
class ServiceMeteoSimule implements IServiceMeteo
{
    public function obtenirPrevisions(float $latitude, float $longitude): array
    {
        $previsions = [];
        $debut = now()->startOfDay();

        for ($h = 0; $h < 72; $h += 3) {
            $date = $debut->copy()->addHours($h);
            mt_srand(crc32(sprintf('%.2f%.2f%s', $latitude, $longitude, $date->toDateString())));
            $pluvieux = mt_rand(1, 100) <= 18; // ~18 % of days are rainy
            $diurne = sin(((int) $date->format('G') - 9) / 24 * 2 * M_PI);
            mt_srand(crc32($date->toDateTimeString().$latitude));

            $previsions[] = [
                'date' => $date,
                'temperature' => round(18 + 7 * $diurne + mt_rand(-15, 15) / 10 - ($pluvieux ? 3 : 0), 1),
                'humidite_air' => round(min(98, 60 - 18 * $diurne + ($pluvieux ? 22 : 0) + mt_rand(-40, 40) / 10), 1),
                'probabilite_pluie' => $pluvieux ? mt_rand(55, 90) : mt_rand(0, 15),
                'precipitation_mm' => $pluvieux ? round(mt_rand(2, 60) / 10, 1) : 0.0,
            ];
        }
        mt_srand();

        return $previsions;
    }

    public function source(): string
    {
        return 'simulation';
    }
}
