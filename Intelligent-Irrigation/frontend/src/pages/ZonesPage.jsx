import { Grid3x3, Plus } from 'lucide-react'
import { useNavigate } from 'react-router'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Pagination from '@/components/ui/Pagination.jsx'
import RowActions from '@/components/ui/RowActions.jsx'
import ConfirmDialog from '@/components/ui/ConfirmDialog.jsx'
import { FilterSelect, SearchInput, Toolbar } from '@/components/ui/Toolbar.jsx'
import ZoneFormModal from '@/features/zones/ZoneFormModal.jsx'
import useList from '@/hooks/useList.js'
import useFetch from '@/hooks/useFetch.js'
import useCrudModals from '@/hooks/useCrudModals.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { zonesService } from '@/services/zonesService.js'
import { parcellesService } from '@/services/parcellesService.js'
import { formatNumber } from '@/utils/format.js'
import { TYPES_IRRIGATION } from '@/utils/labels.js'

export default function ZonesPage() {
  const notify = useToast()
  const navigate = useNavigate()
  const list = useList(zonesService.list)
  const modals = useCrudModals()
  const { data: parcelles } = useFetch(() => parcellesService.options())

  const columns = [
    { key: 'nom', header: 'Zone', render: (z) => <span className="font-medium">{z.nom}</span> },
    { key: 'parcelle', header: 'Parcelle', render: (z) => z.parcelle?.nom },
    { key: 'type_irrigation', header: 'Irrigation', render: (z) => <Badge tone="blue">{z.type_irrigation_label}</Badge> },
    { key: 'superficie', header: 'Superficie', render: (z) => <span className="font-mono">{formatNumber(z.superficie, 2)} ha</span> },
    { key: 'capteurs_count', header: 'Capteurs', className: 'text-right font-mono' },
    { key: 'electrovannes_count', header: 'Vannes', className: 'text-right font-mono' },
    { key: 'actions', header: '', render: (z) => <RowActions onEdit={() => modals.openEdit(z)} onDelete={() => modals.openDelete(z)} /> },
  ]

  return (
    <>
      <PageHeader
        eyebrow="Exploitation"
        title="Zones d'irrigation"
        description="Secteurs irrigués indépendamment au sein de chaque parcelle."
        actions={<Button icon={Plus} onClick={modals.openCreate}>Nouvelle zone</Button>}
      />
      <Card>
        <Toolbar>
          <SearchInput value={list.params.search} onChange={(v) => list.setParam('search', v)} placeholder="Nom de la zone…" />
          <FilterSelect label="Parcelle" value={list.params.parcelle_id} onChange={(v) => list.setParam('parcelle_id', v)}>
            <option value="">Toutes les parcelles</option>
            {parcelles?.map((p) => <option key={p.id} value={p.id}>{p.nom}</option>)}
          </FilterSelect>
          <FilterSelect label="Technique" value={list.params.type_irrigation} onChange={(v) => list.setParam('type_irrigation', v)}>
            <option value="">Toutes les techniques</option>
            {TYPES_IRRIGATION.map((t) => <option key={t.value} value={t.value}>{t.label}</option>)}
          </FilterSelect>
        </Toolbar>
        <DataTable onRowClick={(z) => navigate(`/zones/${z.id}`)} columns={columns} rows={list.rows} loading={list.loading} error={list.error} onRetry={list.reload} empty={{ icon: Grid3x3, title: 'Aucune zone' }} />
        <Pagination meta={list.meta} onPage={(p) => list.setParam('page', p)} />
      </Card>

      {modals.editing && (
        <ZoneFormModal
          open
          zone={modals.editing.id ? modals.editing : null}
          onClose={modals.closeEdit}
          onSaved={() => {
            notify(modals.editing.id ? 'Zone mise à jour.' : 'Zone créée.')
            modals.closeEdit()
            list.reload()
          }}
        />
      )}
      <ConfirmDialog
        open={Boolean(modals.deleting)}
        onClose={modals.closeDelete}
        title="Supprimer la zone ?"
        message={`La zone « ${modals.deleting?.nom} » ainsi que ses capteurs et électrovannes seront supprimés.`}
        onConfirm={async () => {
          await zonesService.remove(modals.deleting.id)
          notify('Zone supprimée.')
          list.reload()
        }}
      />
    </>
  )
}
