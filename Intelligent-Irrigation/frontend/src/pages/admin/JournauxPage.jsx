import { ScrollText } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Pagination from '@/components/ui/Pagination.jsx'
import { FilterSelect, SearchInput, Toolbar } from '@/components/ui/Toolbar.jsx'
import useList from '@/hooks/useList.js'
import { adminService } from '@/services/adminService.js'
import { formatDateTime } from '@/utils/format.js'
import { GRAVITES, toneFor } from '@/utils/labels.js'

/** Use case « Consulter les journaux ». */
export default function JournauxPage() {
  const list = useList(adminService.journaux)

  const columns = [
    { key: 'horodatage', header: 'Horodatage', render: (e) => <span className="whitespace-nowrap font-mono text-xs">{formatDateTime(e.horodatage)}</span> },
    { key: 'niveau', header: 'Niveau', render: (e) => <Badge tone={toneFor(GRAVITES, e.niveau)}>{e.niveau_label}</Badge> },
    { key: 'action', header: 'Action', render: (e) => <span className="font-mono text-xs">{e.action}</span> },
    { key: 'details', header: 'Détails', render: (e) => <span className="text-sm text-muted">{e.details}</span> },
    { key: 'utilisateur', header: 'Utilisateur', render: (e) => (e.utilisateur ? <span className="text-sm">{e.utilisateur.nom_complet}</span> : <span className="text-xs text-faint">anonyme</span>) },
    { key: 'ip', header: 'IP', render: (e) => <span className="font-mono text-xs text-muted">{e.ip ?? '—'}</span> },
  ]

  return (
    <>
      <PageHeader eyebrow="Administration" title="Journal d'activité" description="Traçabilité des connexions, échecs d'authentification et modifications des données." />
      <Card>
        <Toolbar>
          <SearchInput value={list.params.search} onChange={(v) => list.setParam('search', v)} placeholder="Action ou détail…" />
          <FilterSelect label="Niveau" value={list.params.niveau} onChange={(v) => list.setParam('niveau', v)}>
            <option value="">Tous les niveaux</option>
            {GRAVITES.map((g) => <option key={g.value} value={g.value}>{g.label}</option>)}
          </FilterSelect>
          <div className="flex items-center gap-2 text-sm text-muted">
            <input type="date" aria-label="Du" value={list.params.du ?? ''} onChange={(e) => list.setParam('du', e.target.value)} className="h-9 rounded-lg border border-line bg-surface px-2 text-sm text-ink" />
            <span>→</span>
            <input type="date" aria-label="Au" value={list.params.au ?? ''} onChange={(e) => list.setParam('au', e.target.value)} className="h-9 rounded-lg border border-line bg-surface px-2 text-sm text-ink" />
          </div>
        </Toolbar>
        <DataTable columns={columns} rows={list.rows} loading={list.loading} error={list.error} onRetry={list.reload} empty={{ icon: ScrollText, title: 'Aucune entrée' }} />
        <Pagination meta={list.meta} onPage={(p) => list.setParam('page', p)} />
      </Card>
    </>
  )
}
