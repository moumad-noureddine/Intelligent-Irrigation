import { AlertTriangle, BellOff, CheckCheck, Check } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import ErrorState from '@/components/ui/ErrorState.jsx'
import EmptyState from '@/components/ui/EmptyState.jsx'
import Pagination from '@/components/ui/Pagination.jsx'
import { FilterSelect, Toolbar } from '@/components/ui/Toolbar.jsx'
import useList from '@/hooks/useList.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { alertesService } from '@/services/alertesService.js'
import { formatDateTime, formatRelative } from '@/utils/format.js'
import { GRAVITES, toneFor } from '@/utils/labels.js'

const iconTone = { CRITIQUE: 'bg-alert-50 text-alert-500', AVERTISSEMENT: 'bg-soil-50 text-soil-500', INFO: 'bg-water-50 text-water-500' }

export default function AlertesPage() {
  const notify = useToast()
  const list = useList(alertesService.list, { acquittee: '0' })

  return (
    <>
      <PageHeader
        eyebrow="Supervision"
        title="Alertes"
        description="Générées par le moteur d'irrigation quand une mesure sort des seuils configurés pour la parcelle."
        actions={<Button variant="secondary" icon={CheckCheck} onClick={async () => { const r = await alertesService.acquitterTout(); notify(r.message); list.reload() }}>Tout acquitter</Button>}
      />
      <Card>
        <Toolbar>
          <FilterSelect label="État" value={list.params.acquittee} onChange={(v) => list.setParam('acquittee', v)}>
            <option value="0">Non acquittées</option>
            <option value="1">Acquittées</option>
            <option value="">Toutes</option>
          </FilterSelect>
          <FilterSelect label="Gravité" value={list.params.gravite} onChange={(v) => list.setParam('gravite', v)}>
            <option value="">Toutes gravités</option>
            {GRAVITES.map((g) => <option key={g.value} value={g.value}>{g.label}</option>)}
          </FilterSelect>
        </Toolbar>
        {list.error ? <ErrorState error={list.error} onRetry={list.reload} />
          : list.loading && !list.rows.length ? <div className="flex justify-center py-16"><Spinner /></div>
          : !list.rows.length ? <EmptyState icon={BellOff} title="Aucune alerte" description="Tout est dans les seuils." />
          : (
            <ul className={`divide-y divide-line ${list.loading ? 'opacity-60' : ''}`}>
              {list.rows.map((a) => (
                <li key={a.id} className="flex items-start gap-4 px-5 py-4">
                  <span className={`flex size-9 shrink-0 items-center justify-center rounded-full ${iconTone[a.gravite]}`}><AlertTriangle className="size-4" /></span>
                  <div className="min-w-0 flex-1">
                    <p className="text-sm text-ink">{a.message}</p>
                    <p className="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-muted">
                      <Badge tone={toneFor(GRAVITES, a.gravite)}>{a.gravite_label}</Badge>
                      <span>{a.type_label}</span>·<span>{a.parcelle?.nom}</span>·<span title={formatDateTime(a.created_at)}>{formatRelative(a.created_at)}</span>
                    </p>
                  </div>
                  {a.acquittee ? (
                    <Badge tone="green">Acquittée</Badge>
                  ) : (
                    <Button size="sm" variant="secondary" icon={Check} onClick={async () => { await alertesService.acquitter(a.id); notify('Alerte acquittée.'); list.reload() }}>Acquitter</Button>
                  )}
                </li>
              ))}
            </ul>
          )}
        <Pagination meta={list.meta} onPage={(p) => list.setParam('page', p)} />
      </Card>
    </>
  )
}
