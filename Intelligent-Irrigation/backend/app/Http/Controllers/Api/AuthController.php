<?php

namespace App\Http\Controllers\Api;

use App\Enums\NiveauGravite;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\PasswordRequest;
use App\Http\Requests\Auth\ProfileRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\JournalActivite;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Token-based authentication with Laravel Sanctum.
 * UML: Utilisateur.seConnecter() / seDeconnecter().
 */
class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([...$request->validated(), 'role' => Role::Agriculteur, 'actif' => true]);
        JournalActivite::enregistrer('auth.inscription', $user->email, user: $user);

        return response()->json([
            'user' => new UserResource($user),
            'token' => $user->createToken('spa')->plainTextToken,
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->string('email'))->first();

        if (! $user || ! Hash::check($request->string('password'), $user->password)) {
            JournalActivite::enregistrer('auth.echec_connexion', (string) $request->string('email'), NiveauGravite::Avertissement, $user);
            throw ValidationException::withMessages([
                'email' => 'Ces identifiants ne correspondent à aucun compte.',
            ]);
        }

        if (! $user->actif) {
            throw ValidationException::withMessages([
                'email' => 'Ce compte a été désactivé par un administrateur.',
            ]);
        }

        JournalActivite::enregistrer('auth.connexion', $user->email, user: $user);

        return response()->json([
            'user' => new UserResource($user),
            'token' => $user->createToken('spa')->plainTextToken,
        ]);
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    /** Revoke only the token used for the current request. */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        JournalActivite::enregistrer('auth.deconnexion', $request->user()->email);

        return response()->json(['message' => 'Déconnexion réussie.']);
    }

    /** PUT /auth/profile — UML Utilisateur.modifierProfil(). */
    public function updateProfile(ProfileRequest $request): UserResource
    {
        $request->user()->update($request->validated());

        return new UserResource($request->user()->refresh());
    }

    /** PUT /auth/password — other sessions (tokens) are revoked. */
    public function updatePassword(PasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update(['password' => $request->validated('password')]);
        $user->tokens()->whereKeyNot($user->currentAccessToken()->id)->delete();

        return response()->json(['message' => 'Mot de passe modifié. Les autres sessions ont été déconnectées.']);
    }
}
