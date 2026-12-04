import { useState } from 'react'
import { Droplets, OctagonX, Plus, Square } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Pagination from '@/components/ui/Pagination.jsx'
import { FilterSelect, Toolbar } from '@/components/ui/Toolbar.jsx'
import OperationFormModal from '@/features/operations/OperationFormModal.jsx'
import useList from '@/hooks/useList.js'
import useFetch from '@/hooks/useFetch.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { sessionsService } from '@/services/sessionsService.js'
import { parcellesService } from '@/services/parcellesService.js'
import { errorMessage, formatDateTime, formatDuration, formatVolume } from '@/utils/format.js'
import { MODES_IRRIGATION, STATUTS_SESSION, toneFor } from '@/utils/labels.js'

export default function OperationsPage() {
  const notify = useToast()
  const list = useList(sessionsService.list)
  const { data: parcelles } = useFetch(() => parcellesService.options())
  const [creating, setCreating] = useState(false)

  async function act(fn, msg) {
    try {
      await fn()
      notify(msg)
      list.reload()
    } catch (e) {
      notify(errorMessage(e), 'error')
    }
  }

  const columns = [
    { key: 'debut', header: 'Début', render: (s) => <span className="whitespace-nowrap">{formatDateTime(s.debut)}</span> },
    {
      key: 'zone',
      header: 'Parcelle / zone',
      render: (s) => (
        <div>
          <p className="font-medium">{s.zone?.nom}</p>
          <p className="text-xs text-muted">{s.parcelle?.nom} · <span className="font-mono">{s.electrovanne?.reference}</span></p>
        </div>
      ),
    },
    { key: 'mode', header: 'Mode', render: (s) => <div><Badge tone={toneFor(MODES_IRRIGATION, s.mode)}>{s.mode_label}</Badge>{s.programmation && <p className="mt-1 max-w-[160px] truncate text-xs text-muted">{s.programmation.nom}</p>}</div> },
    { key: 'duree', header: 'Durée', render: (s) => <span className="font-mono">{formatDuration(s.duree_minutes)}</span> },
    { key: 'volume', header: 'Volume', className: 'text-right', render: (s) => <span className="font-mono">{formatVolume(s.volume_eau_litres)}</span> },
    { key: 'statut', header: 'Statut', render: (s) => <Badge tone={toneFor(STATUTS_SESSION, s.statut)} dot>{s.statut_label}</Badge> },
    {
      key: 'actions',
      header: '',
      render: (s) =>
        s.statut === 'EN_COURS' && (
          <div className="flex justify-end gap-1">
            <Button size="sm" variant="secondary" icon={Square} onClick={() => act(() => sessionsService.terminer(s.id), 'Session terminée.')}>Terminer</Button>
            <button onClick={() => act(() => sessionsService.interrompre(s.id), 'Session interrompue.')} className="rounded-md p-1.5 text-faint hover:bg-alert-50 hover:text-alert-500" title="Arrêt d'urgence" aria-label="Arrêt d'urgence">
              <OctagonX className="size-4" />
            </button>
          </div>
        ),
    },
  ]

  return (
    <>
      <PageHeader
        eyebrow="Irrigation"
        title="Opérations d'irrigation"
        description="Historique des sessions manuelles, programmées et automatiques avec l'eau consommée."
        actions={<Button icon={Plus} onClick={() => setCreating(true)}>Enregistrer une opération</Button>}
      />
      <Card>
        <Toolbar>
          <FilterSelect label="Parcelle" value={list.params.parcelle_id} onChange={(v) => list.setParam('parcelle_id', v)}>
            <option value="">Toutes les parcelles</option>
            {parcelles?.map((p) => <option key={p.id} value={p.id}>{p.nom}</option>)}
          </FilterSelect>
          <FilterSelect label="Mode" value={list.params.mode} onChange={(v) => list.setParam('mode', v)}>
            <option value="">Tous les modes</option>
            {MODES_IRRIGATION.map((m) => <option key={m.value} value={m.value}>{m.label}</option>)}
          </FilterSelect>
          <FilterSelect label="Statut" value={list.params.statut} onChange={(v) => list.setParam('statut', v)}>
            <option value="">Tous les statuts</option>
            {STATUTS_SESSION.map((s) => <option key={s.value} value={s.value}>{s.label}</option>)}
          </FilterSelect>
          <div className="flex items-center gap-2 text-sm text-muted">
            <input type="date" aria-label="Du" value={list.params.du ?? ''} onChange={(e) => list.setParam('du', e.target.value)} className="h-9 rounded-lg border border-line bg-surface px-2 text-sm text-ink" />
            <span>→</span>
            <input type="date" aria-label="Au" value={list.params.au ?? ''} onChange={(e) => list.setParam('au', e.target.value)} className="h-9 rounded-lg border border-line bg-surface px-2 text-sm text-ink" />
          </div>
        </Toolbar>
        {list.raw?.totaux && (
          <div className="flex items-center gap-2 border-b border-line bg-water-50/50 px-5 py-2.5 text-sm text-water-700">
            <Droplets className="size-4" /> Volume total de la sélection : <strong className="font-mono">{formatVolume(list.raw.totaux.volume_litres)}</strong>
          </div>
        )}
        <DataTable columns={columns} rows={list.rows} loading={list.loading} error={list.error} onRetry={list.reload} empty={{ icon: Droplets, title: 'Aucune opération', description: 'Aucune session ne correspond aux filtres.' }} />
        <Pagination meta={list.meta} onPage={(p) => list.setParam('page', p)} />
      </Card>
      {creating && <OperationFormModal onClose={() => setCreating(false)} onSaved={() => { setCreating(false); notify('Opération enregistrée.'); list.reload() }} />}
    </>
  )
}
