<?php

use Illuminate\Support\Facades\Route;

/*
| The project is an API-only back-end: the user interface is the React
| application located in ../frontend. The root URL only describes the API.
*/
Route::get('/', function () {
    return response()->json([
        'application' => config('app.name'),
        'description' => 'API REST Laravel du projet Intelligent Irrigation',
        'api' => url('/api'),
        'health' => url('/api/health'),
    ]);
});
