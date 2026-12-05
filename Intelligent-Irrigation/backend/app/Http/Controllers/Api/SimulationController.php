<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MoteurIrrigation;
use App\Services\SimulateurCapteurs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Demonstration triggers: the same services are run automatically by the
 * scheduler (capteurs:simuler, irrigation:cycle).
 */
class SimulationController extends Controller
{
    /** POST /simulation/mesures — one simulated reading per active sensor of the user. */
    public function mesures(Request $request, SimulateurCapteurs $simulateur): JsonResponse
    {
        $resultat = $simulateur->collecter($request->user());

        return response()->json([
            'message' => sprintf('%d mesure(s) simulée(s), %d alerte(s) générée(s).', $resultat['mesures']->count(), $resultat['alertes']),
            'mesures' => $resultat['mesures']->count(),
            'alertes' => $resultat['alertes'],
            'simulation' => true,
        ]);
    }

    /** POST /simulation/cycle — run one cycle of the irrigation engine now. */
    public function cycle(MoteurIrrigation $moteur): JsonResponse
    {
        $r = $moteur->executerCycle();

        return response()->json([
            'message' => "Cycle exécuté : {$r['terminees']} session(s) terminée(s), {$r['programmees']} programmée(s) et {$r['automatiques']} automatique(s) démarrée(s), {$r['rappels']} rappel(s).",
            ...$r,
        ]);
    }
}
