<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ZoneIrrigationRequest;
use App\Http\Resources\ZoneIrrigationResource;
use App\Models\ZoneIrrigation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/** Management of irrigation zones (CRUD + filters). */
class ZoneIrrigationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $zones = ZoneIrrigation::appartenantA($request->user())
            ->with('parcelle')
            ->withCount(['capteurs', 'electrovannes', 'cultures'])
            ->when($request->query('search'), fn ($q, $s) => $q->where('nom', 'like', "%{$s}%"))
            ->when($request->query('parcelle_id'), fn ($q, $id) => $q->where('parcelle_id', $id))
            ->when($request->query('type_irrigation'), fn ($q, $t) => $q->where('type_irrigation', $t))
            ->orderBy('parcelle_id')
            ->orderBy('nom')
            ->paginate(min((int) $request->query('per_page', 10), 100))
            ->withQueryString();

        return ZoneIrrigationResource::collection($zones);
    }

    public function store(ZoneIrrigationRequest $request): JsonResponse
    {
        $zone = ZoneIrrigation::create($request->validated());

        return (new ZoneIrrigationResource($zone->load('parcelle')))->response()->setStatusCode(201);
    }

    public function show(ZoneIrrigation $zone): ZoneIrrigationResource
    {
        Gate::authorize('view', $zone);

        return new ZoneIrrigationResource($zone
            ->load(['parcelle', 'capteurs.derniereMesure', 'electrovannes.sessionEnCours', 'cultures', 'programmations.electrovannes'])
            ->loadCount(['capteurs', 'electrovannes', 'cultures']));
    }

    public function update(ZoneIrrigationRequest $request, ZoneIrrigation $zone): ZoneIrrigationResource
    {
        Gate::authorize('update', $zone);
        $zone->update($request->validated());

        return new ZoneIrrigationResource($zone->load('parcelle'));
    }

    public function destroy(ZoneIrrigation $zone): JsonResponse
    {
        Gate::authorize('delete', $zone);
        $zone->delete();

        return response()->json(null, 204);
    }
}
