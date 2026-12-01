<?php

use App\Http\Controllers\Api\CultureController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\ParcelleController;
use App\Http\Controllers\Api\ZoneIrrigationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API routes — prefix /api
|--------------------------------------------------------------------------
| Day2: first read-only endpoints. They are temporarily public; the
| Sanctum authentication layer is added on Day3.
*/

Route::get('/health', HealthController::class);

Route::get('/parcelles', [ParcelleController::class, 'index']);
Route::get('/parcelles/{parcelle}', [ParcelleController::class, 'show']);
Route::get('/zones', [ZoneIrrigationController::class, 'index']);
Route::get('/zones/{zone}', [ZoneIrrigationController::class, 'show']);
Route::get('/cultures', [CultureController::class, 'index']);
