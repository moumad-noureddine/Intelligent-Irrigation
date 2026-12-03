<?php

namespace Database\Factories;

use App\Models\Parcelle;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Parcelle> */
class ParcelleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nom' => 'Parcelle '.fake()->unique()->word(),
            'localisation' => fake()->city(),
            'superficie' => fake()->randomFloat(2, 1, 10),
            'type_sol' => fake()->randomElement(['Sableux', 'Limoneux', 'Argileux']),
            'statut' => 'active',
        ];
    }
}
