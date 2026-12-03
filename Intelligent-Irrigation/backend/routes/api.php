<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CultureController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\ParcelleController;
use App\Http\Controllers\Api\ZoneIrrigationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API routes — prefix /api
|--------------------------------------------------------------------------
| Day4: full CRUD for plots, irrigation zones and crops. Every business
| endpoint requires a valid "Authorization: Bearer <token>" header.
*/

Route::get('/health', HealthController::class);

// Public authentication endpoints
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

// Protected endpoints
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::apiResource('parcelles', ParcelleController::class);
    Route::apiResource('zones', ZoneIrrigationController::class);
    Route::apiResource('cultures', CultureController::class);
});
