<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CapteurRequest;
use App\Http\Resources\CapteurResource;
use App\Models\Capteur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/** Use case « Gérer les capteurs ». */
class CapteurController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $capteurs = Capteur::appartenantA($request->user())
            ->with(['zone.parcelle', 'derniereMesure'])
            ->when($request->query('search'), fn ($q, $s) => $q->where('reference', 'like', "%{$s}%"))
            ->when($request->query('zone_id'), fn ($q, $id) => $q->where('zone_id', $id))
            ->when($request->query('parcelle_id'), fn ($q, $id) => $q->whereHas('zone', fn ($z) => $z->where('parcelle_id', $id)))
            ->when($request->query('type'), fn ($q, $t) => $q->where('type', $t))
            ->when($request->query('etat'), fn ($q, $e) => $q->where('etat', $e))
            ->orderBy('reference')
            ->paginate(min((int) $request->query('per_page', 12), 100))
            ->withQueryString();

        return CapteurResource::collection($capteurs);
    }

    public function store(CapteurRequest $request): JsonResponse
    {
        $capteur = Capteur::create($request->donnees());

        return (new CapteurResource($capteur->load('zone.parcelle')))->response()->setStatusCode(201);
    }

    public function show(Capteur $capteur): CapteurResource
    {
        Gate::authorize('view', $capteur);

        return new CapteurResource($capteur->load(['zone.parcelle', 'derniereMesure'])->loadCount('mesures'));
    }

    public function update(CapteurRequest $request, Capteur $capteur): CapteurResource
    {
        Gate::authorize('update', $capteur);
        $capteur->update($request->donnees());

        return new CapteurResource($capteur->load(['zone.parcelle', 'derniereMesure']));
    }

    public function destroy(Capteur $capteur): JsonResponse
    {
        Gate::authorize('delete', $capteur);
        $capteur->delete();

        return response()->json(null, 204);
    }
}
