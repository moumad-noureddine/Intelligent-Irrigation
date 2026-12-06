<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RapportRequest;
use App\Http\Resources\RapportResource;
use App\Models\JournalActivite;
use App\Models\Rapport;
use App\Services\GenerateurRapport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/** Use case « Générer un rapport » (UML Agriculteur.genererRapport). */
class RapportController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return RapportResource::collection(
            $request->user()->rapports()->with('parcelles')->latest()->paginate(15)
        );
    }

    public function store(RapportRequest $request): JsonResponse
    {
        $rapport = DB::transaction(function () use ($request) {
            $rapport = $request->user()->rapports()->create($request->safe()->except('parcelle_ids'));
            $rapport->parcelles()->sync($request->validated('parcelle_ids'));

            return $rapport;
        });
        JournalActivite::enregistrer('rapport.generation', "Rapport #{$rapport->id} ({$rapport->format->value})");

        return (new RapportResource($rapport->load('parcelles')))->response()->setStatusCode(201);
    }

    /** GET /rapports/{rapport}/telecharger — UML Rapport.exporter(): Fichier. */
    public function telecharger(Request $request, Rapport $rapport, GenerateurRapport $generateur): Response
    {
        abort_unless($rapport->user_id === $request->user()->id, 403);

        return $generateur->exporter($rapport);
    }

    public function destroy(Request $request, Rapport $rapport): JsonResponse
    {
        abort_unless($rapport->user_id === $request->user()->id, 403);
        $rapport->delete();

        return response()->json(null, 204);
    }
}
