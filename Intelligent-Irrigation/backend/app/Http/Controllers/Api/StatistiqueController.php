<?php

namespace App\Http\Controllers\Api;

use App\Enums\TypeCapteur;
use App\Http\Controllers\Controller;
use App\Models\Mesure;
use App\Models\Parcelle;
use App\Models\SessionIrrigation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** GET /statistiques?jours=30 — water consumption and activity statistics. */
class StatistiqueController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $jours = in_array((int) $request->query('jours'), [7, 30, 90], true) ? (int) $request->query('jours') : 30;
        $depuis = now()->subDays($jours - 1)->startOfDay();
        $user = $request->user();

        // Base query: sessions of the user's plots in the period, joined up to the plot.
        $base = fn () => SessionIrrigation::query()
            ->join('electrovannes', 'electrovannes.id', '=', 'sessions_irrigation.electrovanne_id')
            ->join('zones_irrigation', 'zones_irrigation.id', '=', 'electrovannes.zone_id')
            ->join('parcelles', 'parcelles.id', '=', 'zones_irrigation.parcelle_id')
            ->where('parcelles.user_id', $user->id)
            ->where('sessions_irrigation.debut', '>=', $depuis);

        $parJour = $base()
            ->selectRaw('DATE(sessions_irrigation.debut) as jour, SUM(volume_eau_litres) as volume, COUNT(*) as sessions')
            ->groupBy('jour')->get()->keyBy('jour');

        $serie = collect(range($jours - 1, 0))->map(function ($d) use ($parJour) {
            $jour = now()->subDays($d)->toDateString();

            return [
                'jour' => $jour,
                'volume' => round((float) ($parJour[$jour]->volume ?? 0), 2),
                'sessions' => (int) ($parJour[$jour]->sessions ?? 0),
            ];
        })->values();

        $parParcelle = $base()
            ->selectRaw('parcelles.id, parcelles.nom, parcelles.superficie, SUM(volume_eau_litres) as volume, COUNT(*) as sessions')
            ->groupBy('parcelles.id', 'parcelles.nom', 'parcelles.superficie')
            ->orderByDesc('volume')->get()
            ->map(fn ($r) => [
                'id' => $r->id, 'nom' => $r->nom, 'volume' => round((float) $r->volume, 2), 'sessions' => (int) $r->sessions,
                // water depth: 1 mm on 1 ha = 10 m3 = 10 000 L
                'lame_eau_mm' => $r->superficie > 0 ? round($r->volume / ($r->superficie * 10000), 1) : null,
            ]);

        $parZone = $base()
            ->selectRaw('zones_irrigation.id, zones_irrigation.nom, parcelles.nom as parcelle, SUM(volume_eau_litres) as volume, COUNT(*) as sessions')
            ->groupBy('zones_irrigation.id', 'zones_irrigation.nom', 'parcelles.nom')
            ->orderByDesc('volume')->get()
            ->map(fn ($r) => ['id' => $r->id, 'nom' => $r->nom, 'parcelle' => $r->parcelle, 'volume' => round((float) $r->volume, 2), 'sessions' => (int) $r->sessions]);

        $parMode = $base()
            ->selectRaw('sessions_irrigation.mode, SUM(volume_eau_litres) as volume, COUNT(*) as sessions')
            ->groupBy('sessions_irrigation.mode')->get()
            ->map(fn ($r) => ['mode' => $r->mode->value, 'label' => $r->mode->label(), 'volume' => round((float) $r->volume, 2), 'sessions' => (int) $r->sessions]);

        // Daily mean soil moisture per plot (sensor trends).
        $tendances = Mesure::query()
            ->join('capteurs', 'capteurs.id', '=', 'mesures.capteur_id')
            ->join('zones_irrigation', 'zones_irrigation.id', '=', 'capteurs.zone_id')
            ->join('parcelles', 'parcelles.id', '=', 'zones_irrigation.parcelle_id')
            ->where('parcelles.user_id', $user->id)
            ->where('capteurs.type', TypeCapteur::HumiditeSol->value)
            ->where('mesures.horodatage', '>=', $depuis)
            ->selectRaw('DATE(mesures.horodatage) as jour, parcelles.nom as parcelle, AVG(mesures.valeur) as moyenne')
            ->groupBy('jour', 'parcelles.nom')
            ->orderBy('jour')
            ->get()
            ->groupBy('jour')
            ->map(fn ($rows, $jour) => ['jour' => $jour, ...$rows->mapWithKeys(fn ($r) => [$r->parcelle => round((float) $r->moyenne, 1)])->all()])
            ->values();

        $total = (float) $serie->sum('volume');

        return response()->json([
            'periode' => ['jours' => $jours, 'depuis' => $depuis->toDateString(), 'jusqu_au' => now()->toDateString()],
            'totaux' => [
                'volume' => round($total, 2),
                'sessions' => $serie->sum('sessions'),
                'moyenne_journaliere' => round($total / $jours, 2),
                'superficie' => round((float) Parcelle::appartenantA($user)->sum('superficie'), 2),
            ],
            'serie' => $serie,
            'par_parcelle' => $parParcelle,
            'par_zone' => $parZone,
            'par_mode' => $parMode,
            'tendances_humidite' => $tendances,
            'parcelles_suivies' => $tendances->flatMap(fn ($t) => array_keys(collect($t)->except('jour')->all()))->unique()->values(),
        ]);
    }
}
