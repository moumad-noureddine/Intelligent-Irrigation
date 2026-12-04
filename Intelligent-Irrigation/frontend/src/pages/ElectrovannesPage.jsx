import { useState } from 'react'
import { Play, Plus, Square, ToggleRight } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Pagination from '@/components/ui/Pagination.jsx'
import RowActions from '@/components/ui/RowActions.jsx'
import ConfirmDialog from '@/components/ui/ConfirmDialog.jsx'
import { FilterSelect, Toolbar } from '@/components/ui/Toolbar.jsx'
import ElectrovanneFormModal from '@/features/electrovannes/ElectrovanneFormModal.jsx'
import OuvrirVanneModal from '@/features/electrovannes/OuvrirVanneModal.jsx'
import useList from '@/hooks/useList.js'
import useCrudModals from '@/hooks/useCrudModals.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { electrovannesService } from '@/services/electrovannesService.js'
import { errorMessage, formatRelative, formatVolume } from '@/utils/format.js'
import { ETATS_VANNE, toneFor } from '@/utils/labels.js'

export default function ElectrovannesPage() {
  const notify = useToast()
  const list = useList(electrovannesService.list)
  const modals = useCrudModals()
  const [opening, setOpening] = useState(null)
  const [closing, setClosing] = useState(null)

  async function fermer(v) {
    setClosing(v.id)
    try {
      const s = await electrovannesService.fermer(v.id)
      notify(`Irrigation arrêtée — ${formatVolume(s.volume_eau_litres)} distribués.`)
      list.reload()
    } catch (e) {
      notify(errorMessage(e), 'error')
    } finally {
      setClosing(null)
    }
  }

  const columns = [
    { key: 'reference', header: 'Électrovanne', render: (v) => <span className="font-mono font-medium">{v.reference}</span> },
    { key: 'zone', header: 'Parcelle / zone', render: (v) => `${v.zone?.parcelle?.nom} · ${v.zone?.nom}` },
    { key: 'debit_nominal', header: 'Débit nominal', render: (v) => <span className="font-mono">{v.debit_nominal} L/min</span> },
    {
      key: 'etat',
      header: 'État',
      render: (v) => (
        <div>
          <Badge tone={toneFor(ETATS_VANNE, v.etat)} dot>{v.etat_label}</Badge>
          {v.session_en_cours && <p className="mt-1 text-xs text-muted">{v.session_en_cours.mode_label} · depuis {formatRelative(v.session_en_cours.debut).replace('il y a ', '')}</p>}
        </div>
      ),
    },
    {
      key: 'commande',
      header: 'Commande',
      render: (v) =>
        v.session_en_cours ? (
          <Button size="sm" variant="secondary" icon={Square} loading={closing === v.id} onClick={() => fermer(v)}>Arrêter</Button>
        ) : (
          <Button size="sm" variant="secondary" icon={Play} disabled={v.etat === 'EN_DEFAUT'} onClick={() => setOpening(v)}>Démarrer</Button>
        ),
    },
    { key: 'actions', header: '', render: (v) => <RowActions onEdit={() => modals.openEdit(v)} onDelete={() => modals.openDelete(v)} /> },
  ]

  return (
    <>
      <PageHeader
        eyebrow="Irrigation"
        title="Électrovannes"
        description="Commande manuelle des vannes. L'état est géré par le logiciel : aucune vanne physique n'est pilotée."
        actions={<Button icon={Plus} onClick={modals.openCreate}>Nouvelle électrovanne</Button>}
      />
      <Card>
        <Toolbar>
          <FilterSelect label="État" value={list.params.etat} onChange={(v) => list.setParam('etat', v)}>
            <option value="">Tous les états</option>
            {ETATS_VANNE.map((e) => <option key={e.value} value={e.value}>{e.label}</option>)}
          </FilterSelect>
        </Toolbar>
        <DataTable columns={columns} rows={list.rows} loading={list.loading} error={list.error} onRetry={list.reload} empty={{ icon: ToggleRight, title: 'Aucune électrovanne' }} />
        <Pagination meta={list.meta} onPage={(p) => list.setParam('page', p)} />
      </Card>

      {opening && <OuvrirVanneModal vanne={opening} onClose={() => setOpening(null)} onStarted={() => { setOpening(null); notify('Irrigation démarrée.'); list.reload() }} />}
      {modals.editing && (
        <ElectrovanneFormModal open vanne={modals.editing.id ? modals.editing : null} onClose={modals.closeEdit}
          onSaved={() => { notify('Électrovanne enregistrée.'); modals.closeEdit(); list.reload() }} />
      )}
      <ConfirmDialog open={Boolean(modals.deleting)} onClose={modals.closeDelete} title="Supprimer l'électrovanne ?"
        message={`${modals.deleting?.reference} et l'historique de ses sessions seront supprimés.`}
        onConfirm={async () => {
          try { await electrovannesService.remove(modals.deleting.id); notify('Électrovanne supprimée.'); list.reload() } catch (e) { notify(errorMessage(e), 'error') }
        }} />
    </>
  )
}
