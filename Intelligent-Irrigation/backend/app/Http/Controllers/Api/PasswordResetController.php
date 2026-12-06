<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JournalActivite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

/**
 * Use case « Réinitialiser le mot de passe » (UML Utilisateur.reinitialiserMotDePasse).
 * With MAIL_MAILER=log the e-mail (and its link) is written to the Laravel log.
 */
class PasswordResetController extends Controller
{
    public function envoyerLien(Request $request): JsonResponse
    {
        $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink($request->only('email'));

        // Same answer whether the account exists or not (no user enumeration).
        return response()->json(['message' => 'Si un compte correspond à cette adresse, un lien de réinitialisation a été envoyé.']);
    }

    public function reinitialiser(Request $request): JsonResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ]);

        $statut = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function ($user, string $password) {
            $user->forceFill(['password' => $password])->save();
            $user->tokens()->delete();
            JournalActivite::enregistrer('auth.reinitialisation_mot_de_passe', $user->email, user: $user);
        });

        if ($statut !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['email' => 'Ce lien de réinitialisation est invalide ou a expiré.']);
        }

        return response()->json(['message' => 'Mot de passe réinitialisé. Vous pouvez vous connecter.']);
    }
}
