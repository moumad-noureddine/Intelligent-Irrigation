import { Link } from 'react-router'
import { AlertTriangle, ArrowRight, CalendarClock, Droplet, Droplets, Grid3x3, Map, Radio, RefreshCw, Sprout } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card, CardHeader } from '@/components/ui/Card.jsx'
import StatCard from '@/components/ui/StatCard.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import ErrorState from '@/components/ui/ErrorState.jsx'
import ConsumptionChart from '@/components/charts/ConsumptionChart.jsx'
import { sensorMeta } from '@/features/capteurs/sensorMeta.js'
import useFetch from '@/hooks/useFetch.js'
import { useAuth } from '@/contexts/AuthContext.jsx'
import { dashboardService } from '@/services/dashboardService.js'
import { formatDateTime, formatNumber, formatRelative, formatTime, formatVolume } from '@/utils/format.js'
import { GRAVITES, MODES_IRRIGATION, STATUTS_SESSION, toneFor } from '@/utils/labels.js'

export default function DashboardPage() {
  const { user } = useAuth()
  const { data: d, loading, error, reload } = useFetch(() => dashboardService.get())

  if (error) return <Card><ErrorState error={error} onRetry={reload} /></Card>
  if (!d) return <div className="flex justify-center py-24"><Spinner /></div>

  const c = d.compteurs
  return (
    <>
      <PageHeader
        eyebrow={new Date().toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' })}
        title={`Bonjour ${user?.prenom ?? ''}`}
        description={`${c.parcelles} parcelles · ${formatNumber(c.superficie_totale, 1)} ha · ${c.sessions_en_cours} irrigation(s) en cours`}
        actions={<Button variant="secondary" icon={RefreshCw} onClick={reload} loading={loading}>Actualiser</Button>}
      />

      <div className="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <StatCard icon={Map} label="Parcelles" value={c.parcelles} hint={`${formatNumber(c.superficie_totale, 1)} ha cultivables`} />
        <StatCard icon={Grid3x3} label="Zones d'irrigation" value={c.zones} hint={`${c.cultures} culture(s) en croissance`} />
        <StatCard icon={Droplet} label="Humidité moyenne du sol" value={formatNumber(d.humidite_sol_moyenne, 1)} unit="%" tone="water" hint="Dernière mesure de chaque sonde" />
        <StatCard icon={Droplets} label="Eau consommée (7 j)" value={formatVolume(d.consommation.sept_jours)} tone="water" hint={`Aujourd'hui : ${formatVolume(d.consommation.aujourdhui)}`} />
      </div>

      <div className="mt-5 grid gap-5 lg:grid-cols-3">
        <Card className="lg:col-span-2">
          <CardHeader title="Consommation d'eau" subtitle="Volume journalier des 14 derniers jours" action={<span className="font-mono text-sm text-muted">30 j : {formatVolume(d.consommation.trente_jours)}</span>} />
          <div className="px-3 pb-3 pt-4">
            <ConsumptionChart data={d.consommation.serie} />
          </div>
        </Card>

        <Card>
          <CardHeader title="Alertes actives" subtitle={`${c.alertes_non_acquittees} non acquittée(s)`} action={<Link to="/alertes" className="text-xs font-medium text-leaf-600 hover:underline">Tout voir</Link>} />
          {d.alertes.length === 0 ? (
            <p className="px-5 py-10 text-center text-sm text-muted">Aucune alerte en attente.</p>
          ) : (
            <ul className="divide-y divide-line">
              {d.alertes.map((a) => (
                <li key={a.id} className="flex gap-3 px-5 py-3.5">
                  <AlertTriangle className={`mt-0.5 size-4 shrink-0 ${a.gravite === 'CRITIQUE' ? 'text-alert-500' : 'text-soil-500'}`} />
                  <div className="min-w-0">
                    <p className="text-sm text-ink">{a.message}</p>
                    <p className="mt-1 flex items-center gap-2 text-xs text-muted">
                      <Badge tone={toneFor(GRAVITES, a.gravite)}>{a.gravite_label}</Badge> {formatRelative(a.created_at)}
                    </p>
                  </div>
                </li>
              ))}
            </ul>
          )}
        </Card>
      </div>

      <div className="mt-5 grid gap-5 lg:grid-cols-3">
        <Card>
          <CardHeader title="Dernières mesures" subtitle="Capteurs (simulation logicielle)" action={<Link to="/capteurs" className="text-xs font-medium text-leaf-600 hover:underline">Capteurs</Link>} />
          <ul className="divide-y divide-line">
            {d.dernieres_mesures.map((s) => {
              const meta = sensorMeta[s.type]
              return (
                <li key={s.id}>
                  <Link to={`/capteurs/${s.id}`} className="flex items-center gap-3 px-5 py-3 hover:bg-canvas/60">
                    <span className={`flex size-8 items-center justify-center rounded-lg ${meta.tone}`}><meta.icon className="size-4" /></span>
                    <div className="min-w-0 flex-1">
                      <p className="truncate text-sm font-medium">{s.zone?.nom} <span className="font-normal text-muted">· {s.type_label}</span></p>
                      <p className="text-xs text-muted">{formatDateTime(s.derniere_mesure.horodatage)}</p>
                    </div>
                    <p className="font-mono text-sm">{formatNumber(s.derniere_mesure.valeur, 1)} <span className="text-muted">{s.unite}</span></p>
                  </Link>
                </li>
              )
            })}
          </ul>
        </Card>

        <Card>
          <CardHeader title="Prochaines irrigations" action={<Link to="/programmations" className="text-xs font-medium text-leaf-600 hover:underline">Planning</Link>} />
          {d.prochaines_programmations.length === 0 ? (
            <p className="px-5 py-10 text-center text-sm text-muted">Aucune programmation active.</p>
          ) : (
            <ul className="divide-y divide-line">
              {d.prochaines_programmations.map((p) => (
                <li key={p.id} className="flex items-center gap-3 px-5 py-3">
                  <div className="flex w-14 shrink-0 flex-col items-center rounded-lg bg-leaf-50 py-1.5 text-leaf-700">
                    <span className="text-[10px] font-semibold uppercase">{new Date(p.prochaine_execution).toLocaleDateString('fr-FR', { weekday: 'short' })}</span>
                    <span className="font-mono text-sm font-medium">{formatTime(p.prochaine_execution)}</span>
                  </div>
                  <div className="min-w-0">
                    <p className="truncate text-sm font-medium">{p.nom}</p>
                    <p className="truncate text-xs text-muted">{p.zone?.parcelle?.nom} · {p.zone?.nom} · {p.duree_minutes} min</p>
                  </div>
                </li>
              ))}
            </ul>
          )}
        </Card>

        <Card>
          <CardHeader title="Dernières opérations" action={<Link to="/operations" className="text-xs font-medium text-leaf-600 hover:underline">Historique</Link>} />
          <ul className="divide-y divide-line">
            {d.dernieres_operations.map((s) => (
              <li key={s.id} className="flex items-center justify-between gap-3 px-5 py-3">
                <div className="min-w-0">
                  <p className="truncate text-sm font-medium">{s.zone?.nom} <span className="font-normal text-muted">· {s.electrovanne?.reference}</span></p>
                  <p className="mt-0.5 flex items-center gap-1.5 text-xs text-muted">
                    <Badge tone={toneFor(MODES_IRRIGATION, s.mode)}>{s.mode_label}</Badge> {formatDateTime(s.debut)}
                  </p>
                </div>
                <div className="text-right">
                  <p className="font-mono text-sm">{formatVolume(s.volume_eau_litres)}</p>
                  <Badge tone={toneFor(STATUTS_SESSION, s.statut)}>{s.statut_label}</Badge>
                </div>
              </li>
            ))}
          </ul>
        </Card>
      </div>

      <div className="mt-5 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <MiniLink to="/capteurs" icon={Radio} label={`${c.capteurs_actifs}/${c.capteurs} capteurs actifs`} />
        <MiniLink to="/cultures" icon={Sprout} label={`${c.cultures} cultures en croissance`} />
        <MiniLink to="/programmations" icon={CalendarClock} label="Planifier une irrigation" />
        <MiniLink to="/operations" icon={Droplets} label={`${c.sessions_en_cours} session(s) en cours`} />
      </div>
    </>
  )
}

function MiniLink({ to, icon: Icon, label }) {
  return (
    <Link to={to} className="group flex items-center gap-3 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-card hover:border-leaf-200">
      <Icon className="size-4 text-leaf-500" />
      <span className="flex-1 text-ink">{label}</span>
      <ArrowRight className="size-4 text-faint transition-transform group-hover:translate-x-0.5" />
    </Link>
  )
}
