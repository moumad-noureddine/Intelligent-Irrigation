<?php

namespace App\Http\Controllers\Api;

use App\Enums\ModeIrrigation;
use App\Exceptions\IrrigationException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ElectrovanneRequest;
use App\Http\Requests\OuvrirVanneRequest;
use App\Http\Resources\ElectrovanneResource;
use App\Http\Resources\SessionIrrigationResource;
use App\Models\Electrovanne;
use App\Models\JournalActivite;
use App\Services\MoteurIrrigation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/** Use cases « Gérer les électrovannes » and « Commander une vanne ». */
class ElectrovanneController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $vannes = Electrovanne::appartenantA($request->user())
            ->with(['zone.parcelle', 'sessionEnCours'])
            ->when($request->query('zone_id'), fn ($q, $id) => $q->where('zone_id', $id))
            ->when($request->query('parcelle_id'), fn ($q, $id) => $q->whereHas('zone', fn ($z) => $z->where('parcelle_id', $id)))
            ->when($request->query('etat'), fn ($q, $e) => $q->where('etat', $e))
            ->orderBy('reference')
            ->paginate(min((int) $request->query('per_page', 20), 100))
            ->withQueryString();

        return ElectrovanneResource::collection($vannes);
    }

    public function store(ElectrovanneRequest $request): JsonResponse
    {
        $vanne = Electrovanne::create($request->validated());

        return (new ElectrovanneResource($vanne->load('zone.parcelle')))->response()->setStatusCode(201);
    }

    public function show(Electrovanne $electrovanne): ElectrovanneResource
    {
        Gate::authorize('view', $electrovanne);

        return new ElectrovanneResource($electrovanne->load(['zone.parcelle', 'sessionEnCours']));
    }

    public function update(ElectrovanneRequest $request, Electrovanne $electrovanne): ElectrovanneResource
    {
        Gate::authorize('update', $electrovanne);
        $electrovanne->update($request->validated());

        return new ElectrovanneResource($electrovanne->load('zone.parcelle'));
    }

    public function destroy(Electrovanne $electrovanne): JsonResponse
    {
        Gate::authorize('delete', $electrovanne);
        if ($electrovanne->sessions()->enCours()->exists()) {
            throw new IrrigationException('Impossible de supprimer une électrovanne en cours d’irrigation.');
        }
        $electrovanne->delete();

        return response()->json(null, 204);
    }

    /** POST /electrovannes/{id}/ouvrir — manual irrigation start. */
    public function ouvrir(OuvrirVanneRequest $request, Electrovanne $electrovanne, MoteurIrrigation $moteur): JsonResponse
    {
        Gate::authorize('update', $electrovanne);
        $session = $moteur->declencherIrrigation(
            $electrovanne, ModeIrrigation::Manuel, $request->integer('duree_minutes') ?: null, null, $request->input('notes')
        );
        JournalActivite::enregistrer('irrigation.ouverture_manuelle', "Électrovanne {$electrovanne->reference} — session #{$session->id}");

        return (new SessionIrrigationResource($session->load('electrovanne.zone.parcelle')))->response()->setStatusCode(201);
    }

    /** POST /electrovannes/{id}/fermer — stops the running session of this valve. */
    public function fermer(Electrovanne $electrovanne, MoteurIrrigation $moteur): SessionIrrigationResource
    {
        Gate::authorize('update', $electrovanne);
        $session = $electrovanne->sessions()->enCours()->first()
            ?? throw new IrrigationException("Aucune irrigation en cours sur l'électrovanne {$electrovanne->reference}.");

        return new SessionIrrigationResource($moteur->arreterIrrigation($session)->load('electrovanne.zone.parcelle'));
    }
}
