import { Plus, Sprout } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Pagination from '@/components/ui/Pagination.jsx'
import RowActions from '@/components/ui/RowActions.jsx'
import ConfirmDialog from '@/components/ui/ConfirmDialog.jsx'
import { FilterSelect, SearchInput, Toolbar } from '@/components/ui/Toolbar.jsx'
import CultureFormModal from '@/features/cultures/CultureFormModal.jsx'
import useList from '@/hooks/useList.js'
import useFetch from '@/hooks/useFetch.js'
import useCrudModals from '@/hooks/useCrudModals.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { culturesService } from '@/services/culturesService.js'
import { parcellesService } from '@/services/parcellesService.js'
import { formatDate } from '@/utils/format.js'
import { STATUTS_CULTURE, statutCultureTone } from '@/utils/labels.js'

export default function CulturesPage() {
  const notify = useToast()
  const list = useList(culturesService.list)
  const modals = useCrudModals()
  const { data: parcelles } = useFetch(() => parcellesService.options())

  const columns = [
    {
      key: 'nom',
      header: 'Culture',
      render: (c) => (
        <div>
          <p className="font-medium">{c.nom}</p>
          <p className="text-xs text-muted">{c.variete}</p>
        </div>
      ),
    },
    { key: 'parcelle', header: 'Parcelle / zone', render: (c) => `${c.parcelle?.nom ?? ''}${c.zone ? ' · ' + c.zone.nom : ''}` },
    { key: 'date_plantation', header: 'Plantation', render: (c) => formatDate(c.date_plantation) },
    { key: 'date_recolte_prevue', header: 'Récolte prévue', render: (c) => formatDate(c.date_recolte_prevue) },
    { key: 'besoin', header: 'Besoin', render: (c) => (c.besoin_eau_journalier ? <span className="font-mono">{c.besoin_eau_journalier} mm/j</span> : '—') },
    { key: 'statut', header: 'Statut', render: (c) => <Badge tone={statutCultureTone[c.statut]} dot>{c.statut_label}</Badge> },
    { key: 'actions', header: '', render: (c) => <RowActions onEdit={() => modals.openEdit(c)} onDelete={() => modals.openDelete(c)} /> },
  ]

  return (
    <>
      <PageHeader
        eyebrow="Exploitation"
        title="Cultures"
        description="Suivi des cultures implantées, de la plantation à la récolte."
        actions={<Button icon={Plus} onClick={modals.openCreate}>Nouvelle culture</Button>}
      />
      <Card>
        <Toolbar>
          <SearchInput value={list.params.search} onChange={(v) => list.setParam('search', v)} placeholder="Culture ou variété…" />
          <FilterSelect label="Parcelle" value={list.params.parcelle_id} onChange={(v) => list.setParam('parcelle_id', v)}>
            <option value="">Toutes les parcelles</option>
            {parcelles?.map((p) => <option key={p.id} value={p.id}>{p.nom}</option>)}
          </FilterSelect>
          <FilterSelect label="Statut" value={list.params.statut} onChange={(v) => list.setParam('statut', v)}>
            <option value="">Tous les statuts</option>
            {STATUTS_CULTURE.map((s) => <option key={s.value} value={s.value}>{s.label}</option>)}
          </FilterSelect>
        </Toolbar>
        <DataTable columns={columns} rows={list.rows} loading={list.loading} error={list.error} onRetry={list.reload} empty={{ icon: Sprout, title: 'Aucune culture' }} />
        <Pagination meta={list.meta} onPage={(p) => list.setParam('page', p)} />
      </Card>

      {modals.editing && (
        <CultureFormModal
          open
          culture={modals.editing.id ? modals.editing : null}
          onClose={modals.closeEdit}
          onSaved={() => {
            notify(modals.editing.id ? 'Culture mise à jour.' : 'Culture enregistrée.')
            modals.closeEdit()
            list.reload()
          }}
        />
      )}
      <ConfirmDialog
        open={Boolean(modals.deleting)}
        onClose={modals.closeDelete}
        title="Supprimer la culture ?"
        message={`La culture « ${modals.deleting?.nom} » sera supprimée.`}
        onConfirm={async () => {
          await culturesService.remove(modals.deleting.id)
          notify('Culture supprimée.')
          list.reload()
        }}
      />
    </>
  )
}
