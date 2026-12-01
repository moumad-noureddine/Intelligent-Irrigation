<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CultureResource;
use App\Models\Culture;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Day2: read-only endpoint. */
class CultureController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return CultureResource::collection(
            Culture::with(['parcelle', 'zone'])->orderByDesc('date_plantation')->get()
        );
    }
}
