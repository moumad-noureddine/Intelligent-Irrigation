<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlerteResource;
use App\Models\Alerte;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/** Use case « Recevoir des alertes ». */
class AlerteController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $alertes = Alerte::appartenantA($request->user())
            ->with(['parcelle', 'mesure'])
            ->when($request->has('acquittee') && $request->query('acquittee') !== '', fn ($q) => $q->where('acquittee', $request->boolean('acquittee')))
            ->when($request->query('gravite'), fn ($q, $g) => $q->where('gravite', $g))
            ->when($request->query('type'), fn ($q, $t) => $q->where('type', $t))
            ->when($request->query('parcelle_id'), fn ($q, $id) => $q->where('parcelle_id', $id))
            ->latest()
            ->paginate(min((int) $request->query('per_page', 15), 100))
            ->withQueryString();

        return AlerteResource::collection($alertes);
    }

    /** PATCH /alertes/{id}/acquitter — UML Alerte.acquitter(). */
    public function acquitter(Alerte $alerte): AlerteResource
    {
        Gate::authorize('update', $alerte);
        $alerte->acquitter();

        return new AlerteResource($alerte->load('parcelle'));
    }

    /** POST /alertes/acquitter-tout */
    public function acquitterTout(Request $request): JsonResponse
    {
        $n = Alerte::appartenantA($request->user())->where('acquittee', false)->update(['acquittee' => true]);

        return response()->json(['message' => "{$n} alerte(s) acquittée(s).", 'count' => $n]);
    }
}
