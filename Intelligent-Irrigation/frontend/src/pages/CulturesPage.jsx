import { Sprout } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import useFetch from '@/hooks/useFetch.js'
import { culturesService } from '@/services/culturesService.js'
import { formatDate } from '@/utils/format.js'
import { statutCultureTone } from '@/utils/labels.js'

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
  { key: 'statut', header: 'Statut', render: (c) => <Badge tone={statutCultureTone[c.statut]} dot>{c.statut_label}</Badge> },
]

export default function CulturesPage() {
  const { data, loading, error, reload } = useFetch(() => culturesService.list())

  return (
    <>
      <PageHeader eyebrow="Exploitation" title="Cultures" description="Cultures implantées sur les parcelles." />
      <Card>
        <DataTable columns={columns} rows={data} loading={loading} error={error} onRetry={reload} empty={{ icon: Sprout, title: 'Aucune culture' }} />
      </Card>
    </>
  )
}
