import { useNavigate } from 'react-router'
import { Map, Plus } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Pagination from '@/components/ui/Pagination.jsx'
import RowActions from '@/components/ui/RowActions.jsx'
import ConfirmDialog from '@/components/ui/ConfirmDialog.jsx'
import { FilterSelect, SearchInput, Toolbar } from '@/components/ui/Toolbar.jsx'
import ParcelleFormModal from '@/features/parcelles/ParcelleFormModal.jsx'
import useList from '@/hooks/useList.js'
import useCrudModals from '@/hooks/useCrudModals.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { parcellesService } from '@/services/parcellesService.js'
import { formatNumber } from '@/utils/format.js'
import { STATUTS_PARCELLE, statutParcelleTone } from '@/utils/labels.js'

export default function ParcellesPage() {
  const navigate = useNavigate()
  const notify = useToast()
  const list = useList(parcellesService.list, { sort: 'nom', direction: 'asc' })
  const modals = useCrudModals()

  const columns = [
    {
      key: 'nom',
      header: 'Parcelle',
      render: (p) => (
        <div>
          <p className="font-medium">{p.nom}</p>
          <p className="text-xs text-muted">{p.localisation}</p>
        </div>
      ),
    },
    { key: 'superficie', header: 'Superficie', render: (p) => <span className="font-mono">{formatNumber(p.superficie, 2)} ha</span> },
    { key: 'type_sol', header: 'Type de sol' },
    { key: 'zones_count', header: 'Zones', className: 'text-right font-mono' },
    { key: 'cultures_count', header: 'Cultures', className: 'text-right font-mono' },
    { key: 'statut', header: 'Statut', render: (p) => <Badge tone={statutParcelleTone[p.statut]} dot>{p.statut_label}</Badge> },
    { key: 'actions', header: '', render: (p) => <RowActions onEdit={() => modals.openEdit(p)} onDelete={() => modals.openDelete(p)} /> },
  ]

  return (
    <>
      <PageHeader
        eyebrow="Exploitation"
        title="Parcelles"
        description="Créez, modifiez et suivez les parcelles agricoles de votre exploitation."
        actions={<Button icon={Plus} onClick={modals.openCreate}>Nouvelle parcelle</Button>}
      />
      <Card>
        <Toolbar>
          <SearchInput value={list.params.search} onChange={(v) => list.setParam('search', v)} placeholder="Nom, localisation, sol…" />
          <FilterSelect label="Statut" value={list.params.statut} onChange={(v) => list.setParam('statut', v)}>
            <option value="">Tous les statuts</option>
            {STATUTS_PARCELLE.map((s) => <option key={s.value} value={s.value}>{s.label}</option>)}
          </FilterSelect>
          <FilterSelect label="Tri" value={`${list.params.sort}:${list.params.direction}`} onChange={(v) => {
            const [sort, direction] = v.split(':')
            list.setParams((p) => ({ ...p, sort, direction, page: 1 }))
          }}>
            <option value="nom:asc">Nom (A→Z)</option>
            <option value="nom:desc">Nom (Z→A)</option>
            <option value="superficie:desc">Superficie décroissante</option>
            <option value="superficie:asc">Superficie croissante</option>
            <option value="created_at:desc">Plus récentes</option>
          </FilterSelect>
        </Toolbar>
        <DataTable
          columns={columns}
          rows={list.rows}
          loading={list.loading}
          error={list.error}
          onRetry={list.reload}
          onRowClick={(p) => navigate(`/parcelles/${p.id}`)}
          empty={{
            icon: Map,
            title: list.params.search || list.params.statut ? 'Aucun résultat' : 'Aucune parcelle',
            description: list.params.search || list.params.statut ? 'Modifiez la recherche ou les filtres.' : 'Commencez par enregistrer votre première parcelle.',
          }}
        />
        <Pagination meta={list.meta} onPage={(p) => list.setParam('page', p)} />
      </Card>

      {modals.editing && (
        <ParcelleFormModal
          open
          parcelle={modals.editing.id ? modals.editing : null}
          onClose={modals.closeEdit}
          onSaved={(p) => {
            modals.closeEdit()
            notify(modals.editing.id ? 'Parcelle mise à jour.' : `Parcelle « ${p.nom} » créée.`)
            list.reload()
          }}
        />
      )}
      <ConfirmDialog
        open={Boolean(modals.deleting)}
        onClose={modals.closeDelete}
        title="Supprimer la parcelle ?"
        message={`« ${modals.deleting?.nom} » sera supprimée avec ses zones, cultures, capteurs et électrovannes. Cette action est irréversible.`}
        onConfirm={async () => {
          await parcellesService.remove(modals.deleting.id)
          notify('Parcelle supprimée.')
          list.reload()
        }}
      />
    </>
  )
}
