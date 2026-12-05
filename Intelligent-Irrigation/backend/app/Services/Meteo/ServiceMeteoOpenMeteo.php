<?php

namespace App\Services\Meteo;

use App\Contracts\IServiceMeteo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

/**
 * Real forecasts from the free Open-Meteo API (https://open-meteo.com, no API key).
 * Enabled with METEO_DRIVER=open-meteo. Requires outbound Internet access.
 */
class ServiceMeteoOpenMeteo implements IServiceMeteo
{
    public function obtenirPrevisions(float $latitude, float $longitude): array
    {
        $json = Http::timeout(8)->retry(2, 300)->get(config('irrigation.meteo.open_meteo_url'), [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'hourly' => 'temperature_2m,relative_humidity_2m,precipitation_probability,precipitation',
            'forecast_days' => 3,
            'timezone' => config('app.timezone'),
        ])->throw()->json('hourly');

        $previsions = [];
        foreach ($json['time'] as $i => $time) {
            if ($i % 3 !== 0) {
                continue; // keep a 3-hour step like the simulated provider
            }
            $previsions[] = [
                'date' => Carbon::parse($time),
                'temperature' => (float) $json['temperature_2m'][$i],
                'humidite_air' => (float) $json['relative_humidity_2m'][$i],
                'probabilite_pluie' => (float) ($json['precipitation_probability'][$i] ?? 0),
                'precipitation_mm' => (float) ($json['precipitation'][$i] ?? 0),
            ];
        }

        return $previsions;
    }

    public function source(): string
    {
        return 'open-meteo';
    }
}
