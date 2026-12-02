<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ZoneIrrigationResource;
use App\Models\ZoneIrrigation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/** Day3: read endpoints restricted to the authenticated owner. */
class ZoneIrrigationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $zones = ZoneIrrigation::appartenantA($request->user())
            ->with('parcelle')
            ->withCount(['capteurs', 'electrovannes', 'cultures'])
            ->orderBy('nom')
            ->get();

        return ZoneIrrigationResource::collection($zones);
    }

    public function show(ZoneIrrigation $zone): ZoneIrrigationResource
    {
        Gate::authorize('view', $zone);

        return new ZoneIrrigationResource($zone->load('parcelle')->loadCount(['capteurs', 'electrovannes', 'cultures']));
    }
}
