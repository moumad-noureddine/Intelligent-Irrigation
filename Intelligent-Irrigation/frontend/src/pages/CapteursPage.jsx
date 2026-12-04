import { useState } from 'react'
import { Link } from 'react-router'
import { FlaskConical, Plus, Radio } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import ErrorState from '@/components/ui/ErrorState.jsx'
import EmptyState from '@/components/ui/EmptyState.jsx'
import Pagination from '@/components/ui/Pagination.jsx'
import RowActions from '@/components/ui/RowActions.jsx'
import ConfirmDialog from '@/components/ui/ConfirmDialog.jsx'
import SimulationNotice from '@/components/ui/SimulationNotice.jsx'
import { FilterSelect, SearchInput, Toolbar } from '@/components/ui/Toolbar.jsx'
import CapteurFormModal from '@/features/capteurs/CapteurFormModal.jsx'
import { sensorMeta } from '@/features/capteurs/sensorMeta.js'
import useList from '@/hooks/useList.js'
import useCrudModals from '@/hooks/useCrudModals.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { capteursService } from '@/services/capteursService.js'
import { simulationService } from '@/services/dashboardService.js'
import { errorMessage, formatNumber, formatRelative } from '@/utils/format.js'
import { ETATS_CAPTEUR, TYPES_CAPTEUR, toneFor } from '@/utils/labels.js'

export default function CapteursPage() {
  const notify = useToast()
  const list = useList(capteursService.list)
  const modals = useCrudModals()
  const [simulating, setSimulating] = useState(false)

  async function simulate() {
    setSimulating(true)
    try {
      const r = await simulationService.mesures()
      notify(r.message)
      list.reload()
    } catch (e) {
      notify(errorMessage(e), 'error')
    } finally {
      setSimulating(false)
    }
  }

  return (
    <>
      <PageHeader
        eyebrow="Irrigation"
        title="Capteurs"
        description="Sondes d'humidité, de température, de débit et pluviomètres installés dans les zones."
        actions={
          <>
            <Button variant="secondary" icon={FlaskConical} loading={simulating} onClick={simulate}>Simuler un relevé</Button>
            <Button icon={Plus} onClick={modals.openCreate}>Nouveau capteur</Button>
          </>
        }
      />
      <SimulationNotice className="mb-5" />

      <Card>
        <Toolbar>
          <SearchInput value={list.params.search} onChange={(v) => list.setParam('search', v)} placeholder="Référence…" />
          <FilterSelect label="Type" value={list.params.type} onChange={(v) => list.setParam('type', v)}>
            <option value="">Tous les types</option>
            {TYPES_CAPTEUR.map((t) => <option key={t.value} value={t.value}>{t.label}</option>)}
          </FilterSelect>
          <FilterSelect label="État" value={list.params.etat} onChange={(v) => list.setParam('etat', v)}>
            <option value="">Tous les états</option>
            {ETATS_CAPTEUR.map((e) => <option key={e.value} value={e.value}>{e.label}</option>)}
          </FilterSelect>
        </Toolbar>

        {list.error ? (
          <ErrorState error={list.error} onRetry={list.reload} />
        ) : list.loading && !list.rows.length ? (
          <div className="flex justify-center py-16"><Spinner /></div>
        ) : !list.rows.length ? (
          <EmptyState icon={Radio} title="Aucun capteur" description="Ajoutez un capteur à l'une de vos zones." />
        ) : (
          <div className={`grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-3 ${list.loading ? 'opacity-60' : ''}`}>
            {list.rows.map((c) => {
              const meta = sensorMeta[c.type]
              return (
                <Link key={c.id} to={`/capteurs/${c.id}`} className="group rounded-xl border border-line p-4 transition-colors hover:border-leaf-200 hover:bg-leaf-50/30">
                  <div className="flex items-start justify-between gap-2">
                    <span className={`flex size-9 items-center justify-center rounded-lg ${meta.tone}`}><meta.icon className="size-[18px]" /></span>
                    <div className="flex items-center gap-1">
                      <Badge tone={toneFor(ETATS_CAPTEUR, c.etat)} dot>{c.etat_label}</Badge>
                      <RowActions onEdit={() => modals.openEdit(c)} onDelete={() => modals.openDelete(c)} />
                    </div>
                  </div>
                  <p className="mt-3 text-xs text-muted">{c.type_label}</p>
                  <p className="font-mono text-2xl">
                    {c.derniere_mesure ? formatNumber(c.derniere_mesure.valeur, 1) : '—'} <span className="text-sm text-muted">{c.unite}</span>
                  </p>
                  <div className="mt-3 flex items-center justify-between border-t border-line pt-3 text-xs text-muted">
                    <span className="truncate">{c.zone?.parcelle?.nom} · {c.zone?.nom}</span>
                    <span className="shrink-0 font-mono">{c.reference}</span>
                  </div>
                  {c.derniere_mesure && <p className="mt-1 text-[11px] text-faint">Relevé {formatRelative(c.derniere_mesure.horodatage)} · {c.derniere_mesure.source}</p>}
                </Link>
              )
            })}
          </div>
        )}
        <Pagination meta={list.meta} onPage={(p) => list.setParam('page', p)} />
      </Card>

      {modals.editing && (
        <CapteurFormModal open capteur={modals.editing.id ? modals.editing : null} onClose={modals.closeEdit}
          onSaved={() => { notify(modals.editing.id ? 'Capteur mis à jour.' : 'Capteur ajouté.'); modals.closeEdit(); list.reload() }} />
      )}
      <ConfirmDialog open={Boolean(modals.deleting)} onClose={modals.closeDelete} title="Supprimer le capteur ?"
        message={`Le capteur ${modals.deleting?.reference} et tout son historique de mesures seront supprimés.`}
        onConfirm={async () => { await capteursService.remove(modals.deleting.id); notify('Capteur supprimé.'); list.reload() }} />
    </>
  )
}
