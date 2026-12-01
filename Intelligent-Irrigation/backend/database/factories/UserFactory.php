<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'telephone' => fake()->numerify('06########'),
            'role' => Role::Agriculteur,
            'actif' => true,
            'nom_exploitation' => 'Exploitation '.fake()->lastName(),
            'adresse' => fake()->city(),
            'remember_token' => Str::random(10),
        ];
    }

    public function administrateur(): static
    {
        return $this->state(fn () => [
            'role' => Role::Administrateur,
            'niveau_acces' => 1,
            'nom_exploitation' => null,
            'adresse' => null,
        ]);
    }

    public function inactif(): static
    {
        return $this->state(fn () => ['actif' => false]);
    }
}
