<?php

namespace Database\Factories;

use App\Models\Parcelle;
use App\Models\ZoneIrrigation;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ZoneIrrigation> */
class ZoneIrrigationFactory extends Factory
{
    protected $model = ZoneIrrigation::class;

    public function definition(): array
    {
        return [
            'parcelle_id' => Parcelle::factory(),
            'nom' => 'Zone '.fake()->unique()->bothify('??-##'),
            'superficie' => 0.5,
            'type_irrigation' => 'goutte_a_goutte',
        ];
    }
}
