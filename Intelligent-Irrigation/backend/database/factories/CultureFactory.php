<?php

namespace Database\Factories;

use App\Models\Culture;
use App\Models\Parcelle;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Culture> */
class CultureFactory extends Factory
{
    public function definition(): array
    {
        return [
            'parcelle_id' => Parcelle::factory(),
            'nom' => fake()->randomElement(['Tomate', 'Poivron', 'Haricot vert']),
            'date_plantation' => now()->subDays(30)->toDateString(),
            'statut' => 'en_croissance',
        ];
    }
}
