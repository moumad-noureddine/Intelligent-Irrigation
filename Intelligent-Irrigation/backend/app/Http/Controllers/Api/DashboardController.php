<?php

namespace App\Http\Controllers\Api;

use App\Enums\StatutCulture;
use App\Enums\TypeCapteur;
use App\Http\Controllers\Controller;
use App\Http\Resources\AlerteResource;
use App\Http\Resources\CapteurResource;
use App\Http\Resources\ProgrammationResource;
use App\Http\Resources\SessionIrrigationResource;
use App\Models\Alerte;
use App\Models\Capteur;
use App\Models\Culture;
use App\Models\Parcelle;
use App\Models\Programmation;
use App\Models\SessionIrrigation;
use App\Models\ZoneIrrigation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** GET /dashboard — aggregated indicators of the authenticated farmer. */
class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        $capteurs = Capteur::appartenantA($user)->with(['derniereMesure', 'zone.parcelle'])->get();
        $humidites = $capteurs->where('type', TypeCapteur::HumiditeSol)->pluck('derniereMesure.valeur')->filter(fn ($v) => $v !== null);

        $sessions = SessionIrrigation::appartenantA($user);
        $serie = (clone $sessions)
            ->where('debut', '>=', now()->subDays(13)->startOfDay())
            ->selectRaw('DATE(debut) as jour, SUM(volume_eau_litres) as volume, COUNT(*) as nombre')
            ->groupBy('jour')
            ->pluck('volume', 'jour');

        $programmations = Programmation::appartenantA($user)->where('actif', true)->with(['zone.parcelle', 'electrovannes'])->get()
            ->filter(fn ($p) => $p->prochaineExecution() !== null)
            ->sortBy(fn ($p) => $p->prochaineExecution()->timestamp)
            ->take(5)->values();

        return response()->json([
            'compteurs' => [
                'parcelles' => Parcelle::appartenantA($user)->count(),
                'superficie_totale' => round((float) Parcelle::appartenantA($user)->sum('superficie'), 2),
                'zones' => ZoneIrrigation::appartenantA($user)->count(),
                'cultures' => Culture::appartenantA($user)->where('statut', StatutCulture::EnCroissance->value)->count(),
                'capteurs' => $capteurs->count(),
                'capteurs_actifs' => $capteurs->filter->estEnLigne()->count(),
                'sessions_en_cours' => (clone $sessions)->enCours()->count(),
                'alertes_non_acquittees' => Alerte::appartenantA($user)->where('acquittee', false)->where('gravite', '!=', 'INFO')->count(),
                'notifications_non_lues' => $user->notifications()->where('lue', false)->count(),
            ],
            'humidite_sol_moyenne' => $humidites->isEmpty() ? null : round($humidites->avg(), 1),
            'consommation' => [
                'aujourdhui' => round((float) (clone $sessions)->whereDate('debut', today())->sum('volume_eau_litres'), 2),
                'sept_jours' => round((float) (clone $sessions)->where('debut', '>=', now()->subDays(7))->sum('volume_eau_litres'), 2),
                'trente_jours' => round((float) (clone $sessions)->where('debut', '>=', now()->subDays(30))->sum('volume_eau_litres'), 2),
                'serie' => collect(range(13, 0))->map(fn ($d) => [
                    'jour' => $j = now()->subDays($d)->toDateString(),
                    'volume' => round((float) ($serie[$j] ?? 0), 2),
                ])->values(),
            ],
            'dernieres_mesures' => CapteurResource::collection(
                $capteurs->filter(fn ($c) => $c->derniereMesure)->sortByDesc(fn ($c) => $c->derniereMesure->horodatage)->take(6)->values()
            ),
            'prochaines_programmations' => ProgrammationResource::collection($programmations),
            'dernieres_operations' => SessionIrrigationResource::collection(
                (clone $sessions)->with(['electrovanne.zone.parcelle', 'programmation'])->orderByDesc('debut')->take(5)->get()
            ),
            'alertes' => AlerteResource::collection(
                Alerte::appartenantA($user)->where('acquittee', false)->where('gravite', '!=', 'INFO')->with('parcelle')->latest()->take(5)->get()
            ),
        ]);
    }
}
