<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CultureRequest;
use App\Http\Resources\CultureResource;
use App\Models\Culture;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/** Crop management (CRUD + filters). */
class CultureController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $cultures = Culture::appartenantA($request->user())
            ->with(['parcelle', 'zone'])
            ->when($request->query('search'), fn ($q, $s) => $q->where(fn ($q) => $q
                ->where('nom', 'like', "%{$s}%")->orWhere('variete', 'like', "%{$s}%")))
            ->when($request->query('parcelle_id'), fn ($q, $id) => $q->where('parcelle_id', $id))
            ->when($request->query('statut'), fn ($q, $statut) => $q->where('statut', $statut))
            ->orderByDesc('date_plantation')
            ->paginate(min((int) $request->query('per_page', 10), 100))
            ->withQueryString();

        return CultureResource::collection($cultures);
    }

    public function store(CultureRequest $request): JsonResponse
    {
        $culture = Culture::create($request->validated());

        return (new CultureResource($culture->load(['parcelle', 'zone'])))->response()->setStatusCode(201);
    }

    public function show(Culture $culture): CultureResource
    {
        Gate::authorize('view', $culture);

        return new CultureResource($culture->load(['parcelle', 'zone']));
    }

    public function update(CultureRequest $request, Culture $culture): CultureResource
    {
        Gate::authorize('update', $culture);
        $culture->update($request->validated());

        return new CultureResource($culture->load(['parcelle', 'zone']));
    }

    public function destroy(Culture $culture): JsonResponse
    {
        Gate::authorize('delete', $culture);
        $culture->delete();

        return response()->json(null, 204);
    }
}
