<?php

namespace App\Models;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * UML: Utilisateur, specialised by `role` into Agriculteur / Administrateur.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'email', 'password', 'telephone', 'role', 'actif',
        'nom_exploitation', 'adresse', 'niveau_acces',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'actif' => 'boolean',
            'niveau_acces' => 'integer',
        ];
    }

    /** UML association « possède » (Agriculteur 1 — 0..* Parcelle). */
    public function parcelles(): HasMany
    {
        return $this->hasMany(Parcelle::class);
    }

    /** UML association « reçoit » Utilisateur 1 — 0..* Notification. */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function estAdministrateur(): bool
    {
        return $this->role === Role::Administrateur;
    }

    public function getNomCompletAttribute(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }
}
