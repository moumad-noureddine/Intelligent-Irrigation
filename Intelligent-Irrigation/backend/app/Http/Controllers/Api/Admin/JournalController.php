<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\JournalActiviteResource;
use App\Models\JournalActivite;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Use case « Consulter les journaux » (UML Administrateur.consulterJournaux). */
class JournalController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $entrees = JournalActivite::with('utilisateur')
            ->when($request->query('search'), fn ($q, $s) => $q->where(fn ($q) => $q
                ->where('action', 'like', "%{$s}%")->orWhere('details', 'like', "%{$s}%")))
            ->when($request->query('niveau'), fn ($q, $n) => $q->where('niveau', $n))
            ->when($request->query('user_id'), fn ($q, $id) => $q->where('user_id', $id))
            ->when($request->query('du'), fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->query('au'), fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest()
            ->latest('id')
            ->paginate(min((int) $request->query('per_page', 25), 100))
            ->withQueryString();

        return JournalActiviteResource::collection($entrees);
    }
}
