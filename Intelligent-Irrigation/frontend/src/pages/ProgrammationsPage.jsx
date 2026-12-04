import { useState } from 'react'
import { Ban, CalendarClock, Plus } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import ErrorState from '@/components/ui/ErrorState.jsx'
import EmptyState from '@/components/ui/EmptyState.jsx'
import RowActions from '@/components/ui/RowActions.jsx'
import ConfirmDialog from '@/components/ui/ConfirmDialog.jsx'
import { FilterSelect, Toolbar } from '@/components/ui/Toolbar.jsx'
import ProgrammationFormModal from '@/features/programmations/ProgrammationFormModal.jsx'
import useFetch from '@/hooks/useFetch.js'
import useCrudModals from '@/hooks/useCrudModals.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { programmationsService } from '@/services/programmationsService.js'
import { formatDate, formatRelative, formatVolume } from '@/utils/format.js'
import { JOURS } from '@/utils/labels.js'

export default function ProgrammationsPage() {
  const notify = useToast()
  const [statut, setStatut] = useState('actives')
  const { data, loading, error, reload } = useFetch(() => programmationsService.list({ statut }).then((r) => r.data), [statut])
  const modals = useCrudModals()
  const [cancelling, setCancelling] = useState(null)

  return (
    <>
      <PageHeader
        eyebrow="Irrigation"
        title="Programmations"
        description="Planning d'irrigation par zone, trié par prochaine exécution. Les chevauchements sont refusés par l'API."
        actions={<Button icon={Plus} onClick={modals.openCreate}>Nouvelle programmation</Button>}
      />
      <Card>
        <Toolbar>
          <FilterSelect label="Statut" value={statut} onChange={setStatut}>
            <option value="actives">Actives</option>
            <option value="annulees">Annulées</option>
            <option value="">Toutes</option>
          </FilterSelect>
        </Toolbar>
        {error ? <ErrorState error={error} onRetry={reload} />
          : loading && !data ? <div className="flex justify-center py-16"><Spinner /></div>
          : !data?.length ? <EmptyState icon={CalendarClock} title="Aucune programmation" description="Planifiez l'irrigation d'une zone." />
          : (
            <ul className={`divide-y divide-line ${loading ? 'opacity-60' : ''}`}>
              {data.map((p) => (
                <li key={p.id} className="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center">
                  <div className="flex w-full items-center gap-4 sm:w-auto sm:flex-1">
                    <div className={`flex w-16 shrink-0 flex-col items-center rounded-lg py-2 ${p.actif ? 'bg-leaf-50 text-leaf-700' : 'bg-canvas text-faint'}`}>
                      <span className="font-mono text-base font-medium">{p.heure_debut}</span>
                      <span className="text-[10px]">→ {p.heure_fin}</span>
                    </div>
                    <div className="min-w-0">
                      <p className="flex items-center gap-2 font-medium">
                        {p.nom} {!p.actif && <Badge tone="gray">Annulée</Badge>}
                      </p>
                      <p className="text-sm text-muted">{p.zone?.parcelle?.nom} · {p.zone?.nom} · {p.electrovannes.map((v) => v.reference).join(', ')}</p>
                      <div className="mt-1.5 flex flex-wrap items-center gap-1">
                        {p.recurrence === 'unique' ? (
                          <Badge tone="blue">Le {formatDate(p.date_debut)}</Badge>
                        ) : (
                          JOURS.map((j) => (
                            <span key={j.value} className={`rounded px-1.5 py-0.5 text-[11px] font-medium ${p.jours_semaine.includes(j.value) ? 'bg-leaf-100 text-leaf-700' : 'text-faint'}`}>{j.court}</span>
                          ))
                        )}
                      </div>
                    </div>
                  </div>
                  <div className="flex items-center justify-between gap-6 sm:justify-end">
                    <div className="text-right text-sm">
                      <p className="font-mono">{p.duree_minutes} min · {formatVolume(p.volume_estime_litres)}</p>
                      <p className="text-xs text-muted">{p.prochaine_execution ? `Prochaine : ${formatRelative(p.prochaine_execution)}` : 'Aucune exécution à venir'}</p>
                    </div>
                    <div className="flex items-center gap-1">
                      {p.actif && (
                        <button onClick={() => setCancelling(p)} className="rounded-md p-1.5 text-faint hover:bg-soil-50 hover:text-soil-700" title="Annuler" aria-label="Annuler">
                          <Ban className="size-4" />
                        </button>
                      )}
                      <RowActions onEdit={() => modals.openEdit(p)} onDelete={() => modals.openDelete(p)} />
                    </div>
                  </div>
                </li>
              ))}
            </ul>
          )}
      </Card>

      {modals.editing && (
        <ProgrammationFormModal open programmation={modals.editing.id ? modals.editing : null} onClose={modals.closeEdit}
          onSaved={() => { notify('Programmation enregistrée.'); modals.closeEdit(); reload() }} />
      )}
      <ConfirmDialog open={Boolean(cancelling)} onClose={() => setCancelling(null)} title="Annuler la programmation ?" confirmLabel="Annuler la programmation"
        message={`« ${cancelling?.nom} » ne déclenchera plus d'irrigation. L'historique des sessions est conservé.`}
        onConfirm={async () => { await programmationsService.annuler(cancelling.id); notify('Programmation annulée.'); reload() }} />
      <ConfirmDialog open={Boolean(modals.deleting)} onClose={modals.closeDelete} title="Supprimer la programmation ?"
        message="La programmation sera supprimée ; les sessions passées restent dans l'historique."
        onConfirm={async () => { await programmationsService.remove(modals.deleting.id); notify('Programmation supprimée.'); reload() }} />
    </>
  )
}
