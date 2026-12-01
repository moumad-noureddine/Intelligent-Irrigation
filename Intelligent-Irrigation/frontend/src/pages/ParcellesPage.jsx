import { Map } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import useFetch from '@/hooks/useFetch.js'
import { parcellesService } from '@/services/parcellesService.js'
import { formatNumber } from '@/utils/format.js'
import { statutParcelleTone } from '@/utils/labels.js'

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
  { key: 'superficie', header: 'Superficie', render: (p) => `${formatNumber(p.superficie, 2)} ha` },
  { key: 'type_sol', header: 'Type de sol' },
  { key: 'zones_count', header: 'Zones', className: 'text-right' },
  { key: 'cultures_count', header: 'Cultures', className: 'text-right' },
  { key: 'statut', header: 'Statut', render: (p) => <Badge tone={statutParcelleTone[p.statut]} dot>{p.statut_label}</Badge> },
]

export default function ParcellesPage() {
  const { data, loading, error, reload } = useFetch(() => parcellesService.list())

  return (
    <>
      <PageHeader eyebrow="Exploitation" title="Parcelles" description="Parcelles agricoles enregistrées dans la base MySQL (lecture seule à ce stade)." />
      <Card>
        <DataTable
          columns={columns}
          rows={data}
          loading={loading}
          error={error}
          onRetry={reload}
          empty={{ icon: Map, title: 'Aucune parcelle', description: 'Lancez php artisan db:seed pour charger les données de démonstration.' }}
        />
      </Card>
    </>
  )
}
