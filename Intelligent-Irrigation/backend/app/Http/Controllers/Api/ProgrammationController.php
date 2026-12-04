<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProgrammationRequest;
use App\Http\Resources\ProgrammationResource;
use App\Models\Programmation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/** Use case « Programmer l'irrigation ». */
class ProgrammationController extends Controller
{
    /**
     * GET /programmations?statut=actives|annulees&zone_id=&parcelle_id=
     * Active schedules are sorted by next execution (upcoming first).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $programmations = Programmation::appartenantA($request->user())
            ->with(['zone.parcelle', 'electrovannes'])
            ->when($request->query('zone_id'), fn ($q, $id) => $q->where('zone_id', $id))
            ->when($request->query('parcelle_id'), fn ($q, $id) => $q->whereHas('zone', fn ($z) => $z->where('parcelle_id', $id)))
            ->when($request->query('statut') === 'actives', fn ($q) => $q->where('actif', true))
            ->when($request->query('statut') === 'annulees', fn ($q) => $q->where('actif', false))
            ->get()
            ->sortBy(fn (Programmation $p) => $p->prochaineExecution()?->timestamp ?? PHP_INT_MAX)
            ->values();

        return ProgrammationResource::collection($programmations);
    }

    public function store(ProgrammationRequest $request): JsonResponse
    {
        $programmation = DB::transaction(function () use ($request) {
            $p = Programmation::create($request->attributs());
            $p->electrovannes()->sync($request->validated('electrovanne_ids'));

            return $p;
        });

        return (new ProgrammationResource($programmation->load(['zone.parcelle', 'electrovannes'])))
            ->response()->setStatusCode(201);
    }

    public function show(Programmation $programmation): ProgrammationResource
    {
        Gate::authorize('view', $programmation);

        return new ProgrammationResource($programmation->load(['zone.parcelle', 'electrovannes']));
    }

    public function update(ProgrammationRequest $request, Programmation $programmation): ProgrammationResource
    {
        Gate::authorize('update', $programmation);
        DB::transaction(function () use ($request, $programmation) {
            $programmation->update($request->attributs());
            $programmation->electrovannes()->sync($request->validated('electrovanne_ids'));
        });

        return new ProgrammationResource($programmation->load(['zone.parcelle', 'electrovannes']));
    }

    /** PATCH /programmations/{id}/annuler — cancels (deactivates) a schedule, history is kept. */
    public function annuler(Programmation $programmation): ProgrammationResource
    {
        Gate::authorize('update', $programmation);
        $programmation->update(['actif' => false]);

        return new ProgrammationResource($programmation->load(['zone.parcelle', 'electrovannes']));
    }

    public function destroy(Programmation $programmation): JsonResponse
    {
        Gate::authorize('delete', $programmation);
        $programmation->delete(); // sessions keep their history (programmation_id set to NULL)

        return response()->json(null, 204);
    }
}
