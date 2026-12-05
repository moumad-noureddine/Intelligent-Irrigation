<?php

namespace App\Contracts;

/**
 * UML interface IServiceMeteo (actor « API météo »).
 */
interface IServiceMeteo
{
    /**
     * UML obtenirPrevisions(lat, lon): PrevisionMeteo[*]
     *
     * @return list<array{date: \Illuminate\Support\Carbon, temperature: float, humidite_air: float, probabilite_pluie: float, precipitation_mm: float}>
     */
    public function obtenirPrevisions(float $latitude, float $longitude): array;

    /** Identifier stored in previsions_meteo.source. */
    public function source(): string;
}
