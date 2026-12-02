<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ParcelleResource;
use App\Models\Parcelle;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/** Day3: read endpoints restricted to the authenticated owner. */
class ParcelleController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $parcelles = Parcelle::appartenantA($request->user())
            ->withCount(['zones', 'cultures'])
            ->orderBy('nom')
            ->get();

        return ParcelleResource::collection($parcelles);
    }

    public function show(Parcelle $parcelle): ParcelleResource
    {
        Gate::authorize('view', $parcelle);

        return new ParcelleResource($parcelle->load(['zones', 'cultures'])->loadCount(['zones', 'cultures']));
    }
}
