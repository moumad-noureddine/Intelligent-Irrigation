<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\NiveauGravite;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\JournalActivite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Use case « Gérer les utilisateurs » (UML Administrateur.gererUtilisateur). */
class UtilisateurController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $users = User::query()
            ->withCount('parcelles')
            ->when($request->query('search'), fn ($q, $s) => $q->where(fn ($q) => $q
                ->where('nom', 'like', "%{$s}%")->orWhere('prenom', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")->orWhere('nom_exploitation', 'like', "%{$s}%")))
            ->when($request->query('role'), fn ($q, $r) => $q->where('role', $r))
            ->when($request->query('actif') !== null && $request->query('actif') !== '', fn ($q) => $q->where('actif', $request->boolean('actif')))
            ->orderBy('nom')
            ->paginate(min((int) $request->query('per_page', 15), 100))
            ->withQueryString();

        return UserResource::collection($users);
    }

    /** PATCH /admin/utilisateurs/{user} — activate/deactivate an account, change its role. */
    public function update(Request $request, User $user): UserResource
    {
        $data = $request->validate([
            'actif' => ['sometimes', 'boolean'],
            'role' => ['sometimes', Rule::enum(Role::class)],
            'niveau_acces' => ['sometimes', 'nullable', 'integer', 'between:1,3'],
        ]);

        if ($user->is($request->user()) && (($data['actif'] ?? true) === false || ($data['role'] ?? 'administrateur') !== 'administrateur')) {
            throw ValidationException::withMessages(['actif' => 'Vous ne pouvez pas désactiver ou rétrograder votre propre compte.']);
        }

        $user->update($data);
        if (! $user->actif) {
            $user->tokens()->delete(); // immediate logout of a disabled account
        }

        JournalActivite::enregistrer('utilisateur.modification', sprintf('%s : %s', $user->email, json_encode($data)), NiveauGravite::Avertissement);

        return new UserResource($user->loadCount('parcelles'));
    }
}
