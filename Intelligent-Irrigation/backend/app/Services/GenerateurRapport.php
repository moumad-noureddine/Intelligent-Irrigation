<?php

namespace App\Services;

use App\Enums\FormatRapport;
use App\Enums\TypeCapteur;
use App\Models\Mesure;
use App\Models\Rapport;
use App\Models\SessionIrrigation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Use case « Générer un rapport » — UML Rapport.exporter(): Fichier.
 * The report is computed from the database each time it is downloaded.
 */
class GenerateurRapport
{
    /** Data of the report: one block per covered plot. */
    public function donnees(Rapport $rapport): array
    {
        $debut = $rapport->periode_debut->copy()->startOfDay();
        $fin = $rapport->periode_fin->copy()->endOfDay();

        $parcelles = $rapport->parcelles()->with('zones')->orderBy('nom')->get()->map(function ($parcelle) use ($debut, $fin) {
            $sessions = SessionIrrigation::whereHas('electrovanne.zone', fn ($q) => $q->where('parcelle_id', $parcelle->id))
                ->whereBetween('debut', [$debut, $fin])
                ->with('electrovanne.zone', 'programmation')
                ->orderBy('debut')
                ->get();

            $humidite = Mesure::whereHas('capteur', fn ($q) => $q->where('type', TypeCapteur::HumiditeSol->value)
                ->whereHas('zone', fn ($z) => $z->where('parcelle_id', $parcelle->id)))
                ->whereBetween('horodatage', [$debut, $fin]);

            $volume = (float) $sessions->sum('volume_eau_litres');

            return [
                'parcelle' => $parcelle,
                'sessions' => $sessions,
                'volume' => $volume,
                'lame_eau_mm' => $parcelle->superficie > 0 ? round($volume / ($parcelle->superficie * 10000), 1) : null,
                'duree_totale' => $sessions->sum(fn ($s) => $s->dureeMinutes()),
                'humidite_moyenne' => ($avg = (clone $humidite)->avg('valeur')) !== null ? round((float) $avg, 1) : null,
                'humidite_min' => (clone $humidite)->min('valeur'),
                'alertes' => $parcelle->alertes()->whereBetween('created_at', [$debut, $fin])->where('gravite', '!=', 'INFO')->count(),
            ];
        });

        return [
            'rapport' => $rapport,
            'auteur' => $rapport->auteur,
            'blocs' => $parcelles,
            'total_volume' => $parcelles->sum('volume'),
            'total_sessions' => $parcelles->sum(fn ($b) => $b['sessions']->count()),
        ];
    }

    public function exporter(Rapport $rapport): Response
    {
        $nom = sprintf('rapport-irrigation-%s-%s', $rapport->periode_debut->format('Ymd'), $rapport->periode_fin->format('Ymd'));

        return $rapport->format === FormatRapport::Pdf
            ? Pdf::loadView('rapports.rapport', $this->donnees($rapport))->setPaper('a4')->download("{$nom}.pdf")
            : $this->csv($rapport, "{$nom}.csv");
    }

    private function csv(Rapport $rapport, string $fichier): StreamedResponse
    {
        $donnees = $this->donnees($rapport);

        return response()->streamDownload(function () use ($donnees) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so that Excel shows accents correctly
            fputcsv($out, ['Parcelle', 'Zone', 'Electrovanne', 'Debut', 'Fin', 'Duree (min)', 'Volume (L)', 'Mode', 'Statut', 'Programmation'], ';');
            foreach ($donnees['blocs'] as $bloc) {
                foreach ($bloc['sessions'] as $s) {
                    fputcsv($out, [
                        $bloc['parcelle']->nom, $s->electrovanne->zone->nom, $s->electrovanne->reference,
                        $s->debut->format('Y-m-d H:i'), $s->fin?->format('Y-m-d H:i'), $s->dureeMinutes(),
                        number_format((float) $s->volume_eau_litres, 2, ',', ''), $s->mode->label(), $s->statut->label(),
                        $s->programmation?->nom,
                    ], ';');
                }
            }
            fputcsv($out, [], ';');
            fputcsv($out, ['Synthese par parcelle', 'Volume (L)', 'Lame d eau (mm)', 'Sessions', 'Humidite moyenne (%)', 'Alertes'], ';');
            foreach ($donnees['blocs'] as $bloc) {
                fputcsv($out, [
                    $bloc['parcelle']->nom, number_format($bloc['volume'], 2, ',', ''), $bloc['lame_eau_mm'],
                    $bloc['sessions']->count(), $bloc['humidite_moyenne'], $bloc['alertes'],
                ], ';');
            }
            fclose($out);
        }, Str::ascii($fichier), ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
