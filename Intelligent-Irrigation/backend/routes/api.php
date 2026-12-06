<?php

use App\Http\Controllers\Api\Admin\JournalController;
use App\Http\Controllers\Api\Admin\UtilisateurController;
use App\Http\Controllers\Api\AlerteController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CapteurController;
use App\Http\Controllers\Api\CultureController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ElectrovanneController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\MesureController;
use App\Http\Controllers\Api\MeteoController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ParcelleController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\ProgrammationController;
use App\Http\Controllers\Api\RapportController;
use App\Http\Controllers\Api\SeuilIrrigationController;
use App\Http\Controllers\Api\SessionIrrigationController;
use App\Http\Controllers\Api\SimulationController;
use App\Http\Controllers\Api\StatistiqueController;
use App\Http\Controllers\Api\ZoneIrrigationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API routes — prefix /api
|--------------------------------------------------------------------------
| Day7 (final): + reports (CSV/PDF), administration (users, activity log)
| and password reset. See Documentation/API.md for the full reference.
*/

Route::get('/health', HealthController::class);

// Public authentication endpoints
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/forgot-password', [PasswordResetController::class, 'envoyerLien'])->middleware('throttle:5,1');
    Route::post('/reset-password', [PasswordResetController::class, 'reinitialiser'])->middleware('throttle:10,1');
});

// Protected endpoints
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
    Route::put('/auth/password', [AuthController::class, 'updatePassword']);

    Route::get('/dashboard', DashboardController::class);
    Route::get('/statistiques', StatistiqueController::class);

    Route::apiResource('parcelles', ParcelleController::class);
    Route::get('/parcelles/{parcelle}/meteo', [MeteoController::class, 'show']);
    Route::apiResource('zones', ZoneIrrigationController::class);
    Route::apiResource('cultures', CultureController::class);

    Route::apiResource('capteurs', CapteurController::class);
    Route::get('/capteurs/{capteur}/mesures', [MesureController::class, 'index']);
    Route::post('/capteurs/{capteur}/mesures', [MesureController::class, 'store']);

    Route::apiResource('electrovannes', ElectrovanneController::class);
    Route::post('/electrovannes/{electrovanne}/ouvrir', [ElectrovanneController::class, 'ouvrir']);
    Route::post('/electrovannes/{electrovanne}/fermer', [ElectrovanneController::class, 'fermer']);

    Route::apiResource('seuils', SeuilIrrigationController::class)->parameters(['seuils' => 'seuil']);

    Route::apiResource('programmations', ProgrammationController::class);
    Route::patch('/programmations/{programmation}/annuler', [ProgrammationController::class, 'annuler']);

    Route::get('/sessions', [SessionIrrigationController::class, 'index']);
    Route::post('/sessions', [SessionIrrigationController::class, 'store']);
    Route::get('/sessions/{session}', [SessionIrrigationController::class, 'show']);
    Route::post('/sessions/{session}/terminer', [SessionIrrigationController::class, 'terminer']);
    Route::post('/sessions/{session}/interrompre', [SessionIrrigationController::class, 'interrompre']);

    Route::get('/alertes', [AlerteController::class, 'index']);
    Route::patch('/alertes/{alerte}/acquitter', [AlerteController::class, 'acquitter']);
    Route::post('/alertes/acquitter-tout', [AlerteController::class, 'acquitterTout']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{notification}/lue', [NotificationController::class, 'marquerLue']);
    Route::post('/notifications/tout-lire', [NotificationController::class, 'toutLire']);

    Route::get('/rapports', [RapportController::class, 'index']);
    Route::post('/rapports', [RapportController::class, 'store']);
    Route::get('/rapports/{rapport}/telecharger', [RapportController::class, 'telecharger']);
    Route::delete('/rapports/{rapport}', [RapportController::class, 'destroy']);

    Route::post('/simulation/mesures', [SimulationController::class, 'mesures']);
    Route::post('/simulation/cycle', [SimulationController::class, 'cycle']);
});

// Administration (role: administrateur)
Route::middleware(['auth:sanctum', 'role:administrateur'])->prefix('admin')->group(function () {
    Route::get('/utilisateurs', [UtilisateurController::class, 'index']);
    Route::patch('/utilisateurs/{user}', [UtilisateurController::class, 'update']);
    Route::get('/journaux', [JournalController::class, 'index']);
});
