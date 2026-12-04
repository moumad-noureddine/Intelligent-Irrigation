<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MesureRequest;
use App\Http\Resources\MesureResource;
use App\Models\Capteur;
use App\Services\MoteurIrrigation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/** Use case « Consulter les mesures » + manual entry. */
class MesureController extends Controller
{
    private const PERIODES = ['24h' => 24, '7j' => 168, '30j' => 720];

    /** GET /capteurs/{capteur}/mesures?periode=24h|7j|30j — chronological series + statistics. */
    public function index(Request $request, Capteur $capteur): JsonResponse
    {
        Gate::authorize('view', $capteur);
        $heures = self::PERIODES[$request->query('periode', '7j')] ?? 168;

        $mesures = $capteur->mesures()
            ->where('horodatage', '>=', now()->subHours($heures))
            ->orderBy('horodatage')
            ->get();

        return response()->json([
            'data' => MesureResource::collection($mesures),
            'stats' => [
                'min' => $mesures->min('valeur'),
                'max' => $mesures->max('valeur'),
                'moyenne' => $mesures->isEmpty() ? null : round($mesures->avg('valeur'), 2),
                'nombre' => $mesures->count(),
            ],
        ]);
    }

    /** POST /capteurs/{capteur}/mesures — manual reading, checked against thresholds. */
    public function store(MesureRequest $request, Capteur $capteur, MoteurIrrigation $moteur): JsonResponse
    {
        Gate::authorize('update', $capteur);

        $mesure = $capteur->mesures()->create([
            'valeur' => $request->float('valeur'),
            'horodatage' => $request->date('horodatage') ?? now(),
            'source' => 'manuelle',
        ]);
        $alerte = $moteur->verifierSeuils($mesure);

        return response()->json([
            'data' => new MesureResource($mesure),
            'alerte' => $alerte?->message,
        ], 201);
    }
}
