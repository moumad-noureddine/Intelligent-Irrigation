<?php

use App\Http\Controllers\Api\HealthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API routes — prefix /api
|--------------------------------------------------------------------------
| Day1: only the health-check endpoint used by the React front-end to
| confirm that the API and the MySQL connection are reachable.
*/

Route::get('/health', HealthController::class);
