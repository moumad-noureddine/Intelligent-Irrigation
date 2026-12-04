<?php

namespace App\Http\Controllers\Api;

use App\Enums\ModeIrrigation;
use App\Enums\StatutSession;
use App\Http\Controllers\Controller;
use App\Http\Requests\SessionIrrigationRequest;
use App\Http\Resources\SessionIrrigationResource;
use App\Models\SessionIrrigation;
use App\Services\MoteurIrrigation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/** Irrigation operations — use case « Consulter l'historique ». */
class SessionIrrigationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = SessionIrrigation::appartenantA($request->user())
            ->when($request->query('statut'), fn ($q, $s) => $q->where('statut', $s))
            ->when($request->query('mode'), fn ($q, $m) => $q->where('mode', $m))
            ->when($request->query('zone_id'), fn ($q, $id) => $q->whereHas('electrovanne', fn ($v) => $v->where('zone_id', $id)))
            ->when($request->query('parcelle_id'), fn ($q, $id) => $q->whereHas('electrovanne.zone', fn ($z) => $z->where('parcelle_id', $id)))
            ->when($request->query('du'), fn ($q, $d) => $q->whereDate('debut', '>=', $d))
            ->when($request->query('au'), fn ($q, $d) => $q->whereDate('debut', '<=', $d));

        $totalVolume = (clone $query)->sum('volume_eau_litres');

        $sessions = $query->with(['electrovanne.zone.parcelle', 'programmation'])
            ->orderByDesc('debut')
            ->paginate(min((int) $request->query('per_page', 15), 100))
            ->withQueryString();

        return SessionIrrigationResource::collection($sessions)
            ->additional(['totaux' => ['volume_litres' => round((float) $totalVolume, 2)]])
            ->response();
    }

    /** POST /sessions — records a completed manual operation (past). */
    public function store(SessionIrrigationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $session = SessionIrrigation::create([...$data, 'mode' => ModeIrrigation::Manuel, 'statut' => StatutSession::Terminee]);

        if (! isset($data['volume_eau_litres'])) {
            $session->load('electrovanne');
            $session->update(['volume_eau_litres' => round($session->electrovanne->debit_nominal * $session->dureeMinutes(), 2)]);
        }

        return (new SessionIrrigationResource($session->load(['electrovanne.zone.parcelle', 'programmation'])))
            ->response()->setStatusCode(201);
    }

    public function show(SessionIrrigation $session): SessionIrrigationResource
    {
        Gate::authorize('view', $session);

        return new SessionIrrigationResource($session->load(['electrovanne.zone.parcelle', 'programmation']));
    }

    /** POST /sessions/{id}/terminer — normal end (optional measured volume). */
    public function terminer(Request $request, SessionIrrigation $session, MoteurIrrigation $moteur): SessionIrrigationResource
    {
        Gate::authorize('update', $session);
        $volume = $request->validate(['volume_eau_litres' => ['nullable', 'numeric', 'min:0']])['volume_eau_litres'] ?? null;

        return new SessionIrrigationResource(
            $moteur->arreterIrrigation($session, StatutSession::Terminee, $volume)->load(['electrovanne.zone.parcelle', 'programmation'])
        );
    }

    /** POST /sessions/{id}/interrompre — emergency stop. */
    public function interrompre(SessionIrrigation $session, MoteurIrrigation $moteur): SessionIrrigationResource
    {
        Gate::authorize('update', $session);

        return new SessionIrrigationResource(
            $moteur->arreterIrrigation($session, StatutSession::Interrompue)->load(['electrovanne.zone.parcelle', 'programmation'])
        );
    }
}
