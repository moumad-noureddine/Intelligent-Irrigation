<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Rapport d'irrigation</title>
<style>
    @page { margin: 28mm 16mm 20mm 16mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #17251b; }
    header { position: fixed; top: -20mm; left: 0; right: 0; height: 14mm; border-bottom: 1.5px solid #2f7d4a; }
    footer { position: fixed; bottom: -12mm; left: 0; right: 0; font-size: 8px; color: #5d6a5f; text-align: center; }
    h1 { font-size: 18px; margin: 0 0 4px; color: #1f5232; }
    h2 { font-size: 13px; margin: 18px 0 6px; color: #1f5232; border-bottom: 1px solid #d7ebdd; padding-bottom: 3px; }
    .muted { color: #5d6a5f; }
    table { width: 100%; border-collapse: collapse; margin-top: 6px; }
    th { background: #eef6f0; text-align: left; font-weight: bold; padding: 5px 6px; font-size: 9px; }
    td { padding: 4px 6px; border-bottom: 1px solid #e3e6db; }
    .num { text-align: right; }
    .kpis td { border: 1px solid #e3e6db; text-align: center; padding: 8px; }
    .kpis .v { font-size: 14px; font-weight: bold; color: #1d5d89; }
    .note { margin-top: 18px; font-size: 8px; color: #8a5c0f; background: #fbf3e2; padding: 6px 8px; }
</style>
</head>
<body>
<header>
    <table><tr>
        <td style="border:none;padding:0"><strong style="color:#2f7d4a;font-size:12px">Intelligent Irrigation</strong><br><span class="muted">{{ $auteur->nom_exploitation ?? $auteur->nom_complet }}</span></td>
        <td style="border:none;padding:0;text-align:right" class="muted">Rapport n° {{ $rapport->id }}<br>Généré le {{ $rapport->created_at->format('d/m/Y à H:i') }}</td>
    </tr></table>
</header>
<footer>Intelligent Irrigation — Projet Programmation Web Dynamique, FS Agadir — rapport généré automatiquement à partir de la base de données.</footer>

<h1>Rapport d'irrigation</h1>
<p class="muted">Période du {{ $rapport->periode_debut->format('d/m/Y') }} au {{ $rapport->periode_fin->format('d/m/Y') }} — {{ $blocs->count() }} parcelle(s) — établi pour {{ $auteur->nom_complet }}</p>

<table class="kpis"><tr>
    <td><div class="v">{{ number_format($total_volume / 1000, 1, ',', ' ') }} m³</div>Volume d'eau total</td>
    <td><div class="v">{{ $total_sessions }}</div>Sessions d'irrigation</td>
    <td><div class="v">{{ $blocs->sum('alertes') }}</div>Alertes (hors info)</td>
</tr></table>

<h2>Synthèse par parcelle</h2>
<table>
    <thead><tr><th>Parcelle</th><th class="num">Superficie</th><th class="num">Volume</th><th class="num">Lame d'eau</th><th class="num">Sessions</th><th class="num">Humidité moy.</th><th class="num">Alertes</th></tr></thead>
    <tbody>
    @foreach ($blocs as $b)
        <tr>
            <td>{{ $b['parcelle']->nom }}</td>
            <td class="num">{{ number_format($b['parcelle']->superficie, 2, ',', ' ') }} ha</td>
            <td class="num">{{ number_format($b['volume'] / 1000, 2, ',', ' ') }} m³</td>
            <td class="num">{{ $b['lame_eau_mm'] !== null ? number_format($b['lame_eau_mm'], 1, ',', ' ').' mm' : '—' }}</td>
            <td class="num">{{ $b['sessions']->count() }}</td>
            <td class="num">{{ $b['humidite_moyenne'] !== null ? number_format($b['humidite_moyenne'], 1, ',', ' ').' %' : '—' }}</td>
            <td class="num">{{ $b['alertes'] }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

@foreach ($blocs as $b)
    <h2>{{ $b['parcelle']->nom }} <span class="muted" style="font-weight:normal;font-size:10px">— {{ $b['parcelle']->localisation }}</span></h2>
    @if ($b['sessions']->isEmpty())
        <p class="muted">Aucune session d'irrigation sur la période.</p>
    @else
        <table>
            <thead><tr><th>Date</th><th>Zone</th><th>Vanne</th><th>Mode</th><th class="num">Durée</th><th class="num">Volume</th><th>Statut</th></tr></thead>
            <tbody>
            @foreach ($b['sessions'] as $s)
                <tr>
                    <td>{{ $s->debut->format('d/m H:i') }}</td>
                    <td>{{ $s->electrovanne->zone->nom }}</td>
                    <td>{{ $s->electrovanne->reference }}</td>
                    <td>{{ $s->mode->label() }}</td>
                    <td class="num">{{ $s->dureeMinutes() }} min</td>
                    <td class="num">{{ number_format((float) $s->volume_eau_litres, 0, ',', ' ') }} L</td>
                    <td>{{ $s->statut->label() }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endforeach

<p class="note">Les mesures des capteurs utilisées dans ce rapport proviennent du simulateur logiciel du projet (aucun capteur physique n'est raccordé). Les volumes sont calculés à partir du débit nominal des électrovannes et de la durée des sessions, sauf saisie manuelle d'un volume mesuré.</p>
</body>
</html>
