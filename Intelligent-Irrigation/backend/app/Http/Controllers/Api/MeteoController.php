<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PrevisionMeteoResource;
use App\Models\Parcelle;
use App\Services\ServiceMeteo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Throwable;

/** Use case « Évaluer la météo » for one plot. */
class MeteoController extends Controller
{
    /** GET /parcelles/{parcelle}/meteo — forecasts of the next 72 h (?actualiser=1 forces a refresh). */
    public function show(Request $request, Parcelle $parcelle, ServiceMeteo $meteo): JsonResponse
    {
        Gate::authorize('view', $parcelle);

        if ($parcelle->latitude === null || $parcelle->longitude === null) {
            return response()->json(['data' => [], 'message' => 'Renseignez les coordonnées GPS de la parcelle pour obtenir la météo.']);
        }

        try {
            $previsions = $meteo->previsions($parcelle, $request->boolean('actualiser'));
        } catch (Throwable $e) {
            report($e);

            return response()->json(['data' => [], 'message' => 'Le service météo est momentanément indisponible.'], 503);
        }

        $prochaines24h = $previsions->filter(fn ($p) => $p->date->lte(now()->addDay()));

        return response()->json([
            'data' => PrevisionMeteoResource::collection($previsions),
            'resume' => [
                'probabilite_pluie_24h' => $prochaines24h->max('probabilite_pluie'),
                'precipitation_24h_mm' => round((float) $prochaines24h->sum('precipitation_mm'), 1),
                'temperature_max_24h' => $prochaines24h->max('temperature'),
                'irrigation_reportee' => ($prochaines24h->max('probabilite_pluie') ?? 0) >= config('irrigation.seuil_probabilite_pluie'),
                'source' => $previsions->first()?->source,
            ],
        ]);
    }
}
