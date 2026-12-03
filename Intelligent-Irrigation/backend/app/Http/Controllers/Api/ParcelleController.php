<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ParcelleRequest;
use App\Http\Resources\ParcelleResource;
use App\Models\Parcelle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/** Use case « Gérer les parcelles » (CRUD + search, filter, sort, pagination). */
class ParcelleController extends Controller
{
    private const SORTABLE = ['nom', 'superficie', 'created_at'];

    public function index(Request $request): AnonymousResourceCollection
    {
        $sort = in_array($request->query('sort'), self::SORTABLE, true) ? $request->query('sort') : 'nom';
        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';

        $parcelles = Parcelle::appartenantA($request->user())
            ->withCount(['zones', 'cultures'])
            ->when($request->query('search'), fn ($q, $search) => $q->where(fn ($q) => $q
                ->where('nom', 'like', "%{$search}%")
                ->orWhere('localisation', 'like', "%{$search}%")
                ->orWhere('type_sol', 'like', "%{$search}%")))
            ->when($request->query('statut'), fn ($q, $statut) => $q->where('statut', $statut))
            ->orderBy($sort, $direction)
            ->paginate(min((int) $request->query('per_page', 10), 100))
            ->withQueryString();

        return ParcelleResource::collection($parcelles);
    }

    public function store(ParcelleRequest $request): JsonResponse
    {
        $parcelle = $request->user()->parcelles()->create($request->validated());

        return (new ParcelleResource($parcelle->loadCount(['zones', 'cultures'])))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Parcelle $parcelle): ParcelleResource
    {
        Gate::authorize('view', $parcelle);

        return new ParcelleResource($parcelle
            ->load(['zones' => fn ($q) => $q->withCount(['capteurs', 'electrovannes', 'cultures'])->orderBy('nom'), 'cultures.zone'])
            ->loadCount(['zones', 'cultures']));
    }

    public function update(ParcelleRequest $request, Parcelle $parcelle): ParcelleResource
    {
        Gate::authorize('update', $parcelle);
        $parcelle->update($request->validated());

        return new ParcelleResource($parcelle->loadCount(['zones', 'cultures']));
    }

    /** Deleting a plot cascades to its zones, crops, sensors and valves (FK ON DELETE CASCADE). */
    public function destroy(Parcelle $parcelle): JsonResponse
    {
        Gate::authorize('delete', $parcelle);
        $parcelle->delete();

        return response()->json(null, 204);
    }
}
