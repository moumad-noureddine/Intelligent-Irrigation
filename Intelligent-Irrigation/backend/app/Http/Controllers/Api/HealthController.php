<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    /**
     * Report the API status and whether the database connection works.
     */
    public function __invoke(): JsonResponse
    {
        try {
            DB::connection()->getPdo();
            $database = 'ok';
        } catch (Throwable) {
            $database = 'indisponible';
        }

        return response()->json([
            'status' => 'ok',
            'application' => config('app.name'),
            'database' => $database,
            'connection' => config('database.default'),
            'time' => now()->toIso8601String(),
        ], $database === 'ok' ? 200 : 503);
    }
}
