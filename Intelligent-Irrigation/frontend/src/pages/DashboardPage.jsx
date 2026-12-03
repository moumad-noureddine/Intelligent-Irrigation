import { useEffect, useState } from 'react'
import { Activity, Database, Grid3x3, Map, Server, Sprout } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card, CardHeader } from '@/components/ui/Card.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import { fetchHealth } from '@/services/healthService.js'
import { API_URL } from '@/config/app.js'
import { parcellesService } from '@/services/parcellesService.js'
import { zonesService } from '@/services/zonesService.js'
import { culturesService } from '@/services/culturesService.js'

const roadmap = [
  { day: 'Jour 5', label: 'Capteurs, programmation et opérations' },
  { day: 'Jour 6', label: 'Docker, statistiques et notifications' },
]

export default function DashboardPage() {
  const [health, setHealth] = useState(null)
  const [error, setError] = useState(null)
  const [counts, setCounts] = useState(null)

  useEffect(() => {
    fetchHealth()
      .then(setHealth)
      .catch((e) => setError(e.response?.data ?? { message: e.message }))
    Promise.all([parcellesService.list({ per_page: 1 }), zonesService.list({ per_page: 1 }), culturesService.list({ per_page: 1 })])
      .then(([p, z, c]) => setCounts({ parcelles: p.meta.total, zones: z.meta.total, cultures: c.meta.total }))
      .catch(() => setCounts(null))
  }, [])

  return (
    <>
      <PageHeader
        eyebrow="Jour 4 — gestion de l'exploitation"
        title="Tableau de bord"
        description="Données lues depuis MySQL via les premières routes de l'API Laravel."
      />

      <div className="mb-5 grid gap-4 sm:grid-cols-3">
        {[
          { icon: Map, label: 'Parcelles', value: counts?.parcelles },
          { icon: Grid3x3, label: "Zones d'irrigation", value: counts?.zones },
          { icon: Sprout, label: 'Cultures', value: counts?.cultures },
        ].map(({ icon: Icon, label, value }) => (
          <Card key={label} className="flex items-center gap-4 p-5">
            <div className="flex size-11 items-center justify-center rounded-lg bg-leaf-50 text-leaf-600">
              <Icon className="size-5" />
            </div>
            <div>
              <p className="text-xs font-medium text-muted">{label}</p>
              <p className="font-mono text-2xl font-medium">{value ?? '—'}</p>
            </div>
          </Card>
        ))}
      </div>

      <div className="grid gap-5 lg:grid-cols-3">
        <Card className="lg:col-span-2">
          <CardHeader title="État de l'API Laravel" subtitle={API_URL} />
          <div className="p-5">
            {!health && !error && (
              <div className="flex items-center gap-3 text-sm text-muted">
                <Spinner /> Vérification de la connexion…
              </div>
            )}
            {error && (
              <div className="rounded-lg border border-alert-500/20 bg-alert-50 p-4 text-sm text-alert-700">
                API injoignable : {error.message ?? 'erreur inconnue'}. Vérifiez que <code>php artisan serve</code> est lancé.
              </div>
            )}
            {health && (
              <dl className="grid gap-4 sm:grid-cols-3">
                <Status icon={Server} label="API" value={health.status} ok={health.status === 'ok'} />
                <Status icon={Database} label={`Base (${health.connection})`} value={health.database} ok={health.database === 'ok'} />
                <Status icon={Activity} label="Horodatage serveur" value={new Date(health.time).toLocaleTimeString('fr-FR')} ok />
              </dl>
            )}
          </div>
        </Card>

        <Card>
          <CardHeader title="Feuille de route" subtitle="Modules prévus" />
          <ul className="divide-y divide-line">
            {roadmap.map((step) => (
              <li key={step.day} className="flex gap-3 px-5 py-3">
                <Sprout className="mt-0.5 size-4 shrink-0 text-leaf-400" />
                <div>
                  <p className="text-xs font-semibold text-leaf-600">{step.day}</p>
                  <p className="text-sm text-ink">{step.label}</p>
                </div>
              </li>
            ))}
          </ul>
        </Card>
      </div>
    </>
  )
}

function Status({ icon: Icon, label, value, ok }) {
  return (
    <div className="rounded-lg border border-line p-4">
      <dt className="flex items-center gap-2 text-xs font-medium text-muted">
        <Icon className="size-4" /> {label}
      </dt>
      <dd className={`mt-2 font-mono text-lg ${ok ? 'text-leaf-600' : 'text-alert-500'}`}>{value}</dd>
    </div>
  )
}
