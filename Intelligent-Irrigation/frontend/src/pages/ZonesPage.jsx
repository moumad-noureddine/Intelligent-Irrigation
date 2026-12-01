import { Grid3x3 } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import useFetch from '@/hooks/useFetch.js'
import { zonesService } from '@/services/zonesService.js'
import { formatNumber } from '@/utils/format.js'

const columns = [
  { key: 'nom', header: 'Zone', render: (z) => <span className="font-medium">{z.nom}</span> },
  { key: 'parcelle', header: 'Parcelle', render: (z) => z.parcelle?.nom },
  { key: 'type_irrigation', header: 'Irrigation', render: (z) => <Badge tone="blue">{z.type_irrigation_label}</Badge> },
  { key: 'superficie', header: 'Superficie', render: (z) => `${formatNumber(z.superficie, 2)} ha` },
  { key: 'capteurs_count', header: 'Capteurs', className: 'text-right' },
  { key: 'electrovannes_count', header: 'Vannes', className: 'text-right' },
]

export default function ZonesPage() {
  const { data, loading, error, reload } = useFetch(() => zonesService.list())

  return (
    <>
      <PageHeader eyebrow="Exploitation" title="Zones d'irrigation" description="Secteurs irrigués de chaque parcelle." />
      <Card>
        <DataTable columns={columns} rows={data} loading={loading} error={error} onRetry={reload} empty={{ icon: Grid3x3, title: 'Aucune zone' }} />
      </Card>
    </>
  )
}
