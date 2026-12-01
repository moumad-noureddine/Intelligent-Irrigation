<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ParcelleResource;
use App\Models\Parcelle;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Day2: read-only endpoints (authentication arrives on Day3). */
class ParcelleController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $parcelles = Parcelle::withCount(['zones', 'cultures'])->orderBy('nom')->get();

        return ParcelleResource::collection($parcelles);
    }

    public function show(Parcelle $parcelle): ParcelleResource
    {
        return new ParcelleResource($parcelle->load(['zones', 'cultures'])->loadCount(['zones', 'cultures']));
    }
}
