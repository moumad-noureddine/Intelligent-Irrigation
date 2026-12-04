import { Link, useParams } from 'react-router'
import { ArrowLeft, CalendarClock, Radio, ToggleRight } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card, CardHeader } from '@/components/ui/Card.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import ErrorState from '@/components/ui/ErrorState.jsx'
import EmptyState from '@/components/ui/EmptyState.jsx'
import { sensorMeta } from '@/features/capteurs/sensorMeta.js'
import useFetch from '@/hooks/useFetch.js'
import { zonesService } from '@/services/zonesService.js'
import { formatNumber, formatRelative } from '@/utils/format.js'
import { ETATS_CAPTEUR, ETATS_VANNE, JOURS, toneFor } from '@/utils/labels.js'

export default function ZoneDetailPage() {
  const { id } = useParams()
  const { data: z, error, reload } = useFetch(() => zonesService.get(id), [id])

  if (error) return <Card><ErrorState error={error} onRetry={reload} /></Card>
  if (!z) return <div className="flex justify-center py-20"><Spinner /></div>

  return (
    <>
      <Link to="/zones" className="mb-4 inline-flex items-center gap-1.5 text-sm text-muted hover:text-ink"><ArrowLeft className="size-4" /> Zones</Link>
      <PageHeader
        eyebrow={<Link to={`/parcelles/${z.parcelle.id}`} className="hover:underline">{z.parcelle.nom}</Link>}
        title={z.nom}
        description={`${z.type_irrigation_label} · ${formatNumber(z.superficie, 2)} ha${z.description ? ' · ' + z.description : ''}`}
      />
      <div className="grid gap-5 lg:grid-cols-2">
        <Card>
          <CardHeader title="Capteurs" subtitle={`${z.capteurs.length} capteur(s)`} />
          {z.capteurs.length === 0 ? <EmptyState icon={Radio} title="Aucun capteur" /> : (
            <ul className="divide-y divide-line">
              {z.capteurs.map((c) => {
                const meta = sensorMeta[c.type]
                return (
                  <li key={c.id}>
                    <Link to={`/capteurs/${c.id}`} className="flex items-center gap-3 px-5 py-3 hover:bg-canvas/60">
                      <span className={`flex size-8 items-center justify-center rounded-lg ${meta.tone}`}><meta.icon className="size-4" /></span>
                      <div className="flex-1">
                        <p className="text-sm font-medium">{c.type_label} <span className="font-mono text-xs font-normal text-muted">{c.reference}</span></p>
                        <p className="text-xs text-muted">{c.derniere_mesure ? formatRelative(c.derniere_mesure.horodatage) : 'Aucune mesure'}</p>
                      </div>
                      <span className="font-mono text-sm">{formatNumber(c.derniere_mesure?.valeur, 1)} {c.unite}</span>
                      <Badge tone={toneFor(ETATS_CAPTEUR, c.etat)}>{c.etat_label}</Badge>
                    </Link>
                  </li>
                )
              })}
            </ul>
          )}
        </Card>
        <Card>
          <CardHeader title="Électrovannes" subtitle={`${z.electrovannes.length} vanne(s)`} />
          {z.electrovannes.length === 0 ? <EmptyState icon={ToggleRight} title="Aucune électrovanne" /> : (
            <ul className="divide-y divide-line">
              {z.electrovannes.map((v) => (
                <li key={v.id} className="flex items-center justify-between px-5 py-3">
                  <span className="font-mono text-sm">{v.reference}</span>
                  <span className="text-sm text-muted">{v.debit_nominal} L/min</span>
                  <Badge tone={toneFor(ETATS_VANNE, v.etat)} dot>{v.etat_label}</Badge>
                </li>
              ))}
            </ul>
          )}
        </Card>
        <Card className="lg:col-span-2">
          <CardHeader title="Programmations" />
          {z.programmations.length === 0 ? <EmptyState icon={CalendarClock} title="Aucune programmation" /> : (
            <ul className="divide-y divide-line">
              {z.programmations.map((p) => (
                <li key={p.id} className="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                  <div>
                    <p className="text-sm font-medium">{p.nom} {!p.actif && <Badge>Annulée</Badge>}</p>
                    <p className="text-xs text-muted">{p.recurrence === 'unique' ? `Le ${p.date_debut}` : p.jours_semaine.map((j) => JOURS[j - 1].court).join(' · ')} · {p.heure_debut}–{p.heure_fin}</p>
                  </div>
                  <span className="text-xs text-muted">{p.prochaine_execution ? `Prochaine ${formatRelative(p.prochaine_execution)}` : '—'}</span>
                </li>
              ))}
            </ul>
          )}
        </Card>
      </div>
    </>
  )
}
