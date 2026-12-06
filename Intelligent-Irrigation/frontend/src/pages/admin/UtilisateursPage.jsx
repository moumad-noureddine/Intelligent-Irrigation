import { Users } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Pagination from '@/components/ui/Pagination.jsx'
import { FilterSelect, SearchInput, Toolbar } from '@/components/ui/Toolbar.jsx'
import useList from '@/hooks/useList.js'
import { useAuth } from '@/contexts/AuthContext.jsx'
import { useToast } from '@/contexts/ToastContext.jsx'
import { adminService } from '@/services/adminService.js'
import { errorMessage, formatDate } from '@/utils/format.js'

/** Use case « Gérer les utilisateurs ». */
export default function UtilisateursPage() {
  const { user: me } = useAuth()
  const notify = useToast()
  const list = useList(adminService.utilisateurs)

  async function update(u, payload, msg) {
    try {
      await adminService.modifierUtilisateur(u.id, payload)
      notify(msg)
      list.reload()
    } catch (e) {
      notify(errorMessage(e), 'error')
    }
  }

  const columns = [
    {
      key: 'nom',
      header: 'Utilisateur',
      render: (u) => (
        <div className="flex items-center gap-3">
          <span className="flex size-9 items-center justify-center rounded-full bg-leaf-100 text-xs font-semibold text-leaf-700">{u.prenom?.[0]}{u.nom?.[0]}</span>
          <div>
            <p className="font-medium">{u.nom_complet} {u.id === me.id && <span className="text-xs font-normal text-muted">(vous)</span>}</p>
            <p className="text-xs text-muted">{u.email}</p>
          </div>
        </div>
      ),
    },
    { key: 'exploitation', header: 'Exploitation', render: (u) => u.nom_exploitation ?? '—' },
    { key: 'role', header: 'Rôle', render: (u) => <Badge tone={u.role === 'administrateur' ? 'blue' : 'green'}>{u.role === 'administrateur' ? 'Administrateur' : 'Agriculteur'}</Badge> },
    { key: 'inscription', header: 'Inscription', render: (u) => formatDate(u.created_at) },
    { key: 'actif', header: 'Statut', render: (u) => <Badge tone={u.actif ? 'green' : 'red'} dot>{u.actif ? 'Actif' : 'Désactivé'}</Badge> },
    {
      key: 'actions',
      header: '',
      render: (u) =>
        u.id !== me.id && (
          <button
            onClick={() => update(u, { actif: !u.actif }, u.actif ? 'Compte désactivé : ses sessions ont été révoquées.' : 'Compte réactivé.')}
            className={`rounded-lg px-3 py-1.5 text-xs font-medium ring-1 ring-inset ${u.actif ? 'text-alert-700 ring-alert-500/30 hover:bg-alert-50' : 'text-leaf-700 ring-leaf-500/30 hover:bg-leaf-50'}`}
          >
            {u.actif ? 'Désactiver' : 'Réactiver'}
          </button>
        ),
    },
  ]

  return (
    <>
      <PageHeader eyebrow="Administration" title="Utilisateurs" description="Comptes de la plateforme. Un compte désactivé ne peut plus se connecter." />
      <Card>
        <Toolbar>
          <SearchInput value={list.params.search} onChange={(v) => list.setParam('search', v)} placeholder="Nom, e-mail, exploitation…" />
          <FilterSelect label="Rôle" value={list.params.role} onChange={(v) => list.setParam('role', v)}>
            <option value="">Tous les rôles</option>
            <option value="agriculteur">Agriculteurs</option>
            <option value="administrateur">Administrateurs</option>
          </FilterSelect>
          <FilterSelect label="Statut" value={list.params.actif} onChange={(v) => list.setParam('actif', v)}>
            <option value="">Tous</option>
            <option value="1">Actifs</option>
            <option value="0">Désactivés</option>
          </FilterSelect>
        </Toolbar>
        <DataTable columns={columns} rows={list.rows} loading={list.loading} error={list.error} onRetry={list.reload} empty={{ icon: Users, title: 'Aucun utilisateur' }} />
        <Pagination meta={list.meta} onPage={(p) => list.setParam('page', p)} />
      </Card>
    </>
  )
}
