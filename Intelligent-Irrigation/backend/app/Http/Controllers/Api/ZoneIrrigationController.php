<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ZoneIrrigationResource;
use App\Models\ZoneIrrigation;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Day2: read-only endpoints. */
class ZoneIrrigationController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $zones = ZoneIrrigation::with('parcelle')
            ->withCount(['capteurs', 'electrovannes', 'cultures'])
            ->orderBy('nom')
            ->get();

        return ZoneIrrigationResource::collection($zones);
    }

    public function show(ZoneIrrigation $zone): ZoneIrrigationResource
    {
        return new ZoneIrrigationResource($zone->load('parcelle')->loadCount(['capteurs', 'electrovannes', 'cultures']));
    }
}
