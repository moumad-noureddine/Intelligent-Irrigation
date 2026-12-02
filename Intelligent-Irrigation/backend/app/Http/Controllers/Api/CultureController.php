<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CultureResource;
use App\Models\Culture;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Day3: read endpoint restricted to the authenticated owner. */
class CultureController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return CultureResource::collection(
            Culture::appartenantA($request->user())->with(['parcelle', 'zone'])->orderByDesc('date_plantation')->get()
        );
    }
}
