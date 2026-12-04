<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SeuilIrrigationRequest;
use App\Http\Resources\SeuilIrrigationResource;
use App\Models\SeuilIrrigation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/** Use case « Configurer les seuils ». */
class SeuilIrrigationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return SeuilIrrigationResource::collection(
            SeuilIrrigation::appartenantA($request->user())
                ->with('parcelle')
                ->when($request->query('parcelle_id'), fn ($q, $id) => $q->where('parcelle_id', $id))
                ->orderBy('parcelle_id')->orderBy('grandeur')
                ->get()
        );
    }

    public function store(SeuilIrrigationRequest $request): JsonResponse
    {
        return (new SeuilIrrigationResource(SeuilIrrigation::create($request->validated())->load('parcelle')))
            ->response()->setStatusCode(201);
    }

    public function show(SeuilIrrigation $seuil): SeuilIrrigationResource
    {
        Gate::authorize('view', $seuil);

        return new SeuilIrrigationResource($seuil->load('parcelle'));
    }

    public function update(SeuilIrrigationRequest $request, SeuilIrrigation $seuil): SeuilIrrigationResource
    {
        Gate::authorize('update', $seuil);
        $seuil->update($request->validated());

        return new SeuilIrrigationResource($seuil->load('parcelle'));
    }

    public function destroy(SeuilIrrigation $seuil): JsonResponse
    {
        Gate::authorize('delete', $seuil);
        $seuil->delete();

        return response()->json(null, 204);
    }
}
