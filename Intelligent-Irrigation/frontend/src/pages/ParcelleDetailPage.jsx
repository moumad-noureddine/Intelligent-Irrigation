import { useState } from 'react'
import { Link, useNavigate, useParams } from 'react-router'
import { ArrowLeft, Gauge, Grid3x3, MapPin, Pencil, Plus, Sprout, Trash2 } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card, CardHeader } from '@/components/ui/Card.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import ErrorState from '@/components/ui/ErrorState.jsx'
import EmptyState from '@/components/ui/EmptyState.jsx'
import ConfirmDialog from '@/components/ui/ConfirmDialog.jsx'
import ParcelleFormModal from '@/features/parcelles/ParcelleFormModal.jsx'
import ZoneFormModal from '@/features/zones/ZoneFormModal.jsx'
import CultureFormModal from '@/features/cultures/CultureFormModal.jsx'
import SeuilFormModal from '@/features/seuils/SeuilFormModal.jsx'
import MeteoCard from '@/features/meteo/MeteoCard.jsx'
import RowActions from '@/components/ui/RowActions.jsx'
import { seuilsService } from '@/services/seuilsService.js'
import useFetch from '@/hooks/useFetch.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { parcellesService } from '@/services/parcellesService.js'
import { formatDate, formatNumber } from '@/utils/format.js'
import { statutCultureTone, statutParcelleTone } from '@/utils/labels.js'

export default function ParcelleDetailPage() {
  const { id } = useParams()
  const navigate = useNavigate()
  const notify = useToast()
  const { data: p, loading, error, reload } = useFetch(() => parcellesService.get(id), [id])
  const [modal, setModal] = useState(null) // 'edit' | 'zone' | 'culture' | 'delete' | 'seuil'
  const [seuil, setSeuil] = useState(null)
  const seuils = useFetch(() => seuilsService.list({ parcelle_id: id }).then((r) => r.data), [id])

  if (error) return <Card><ErrorState error={error} onRetry={reload} /></Card>
  if (loading && !p) return <div className="flex justify-center py-20"><Spinner /></div>

  const close = () => setModal(null)
  const saved = (msg) => () => {
    close()
    notify(msg)
    reload()
  }

  return (
    <>
      <Link to="/parcelles" className="mb-4 inline-flex items-center gap-1.5 text-sm text-muted hover:text-ink">
        <ArrowLeft className="size-4" /> Parcelles
      </Link>
      <PageHeader
        eyebrow={<span className="inline-flex items-center gap-1"><MapPin className="size-3" /> {p.localisation ?? 'Localisation non renseignée'}</span>}
        title={p.nom}
        description={p.description}
        actions={
          <>
            <Button variant="secondary" icon={Pencil} onClick={() => setModal('edit')}>Modifier</Button>
            <Button variant="secondary" icon={Trash2} onClick={() => setModal('delete')} className="text-alert-700">Supprimer</Button>
          </>
        }
      />

      <div className="mb-5 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <Fact label="Superficie" value={`${formatNumber(p.superficie, 2)} ha`} />
        <Fact label="Type de sol" value={p.type_sol} />
        <Fact label="Statut" value={<Badge tone={statutParcelleTone[p.statut]} dot>{p.statut_label}</Badge>} />
        <Fact label="Coordonnées" value={p.latitude ? `${p.latitude.toFixed(4)}, ${p.longitude.toFixed(4)}` : '—'} mono />
      </div>

      <div className="grid gap-5 lg:grid-cols-2">
        <Card>
          <CardHeader title="Zones d'irrigation" subtitle={`${p.zones.length} zone(s)`} action={<Button size="sm" variant="secondary" icon={Plus} onClick={() => setModal('zone')}>Zone</Button>} />
          {p.zones.length === 0 ? (
            <EmptyState icon={Grid3x3} title="Aucune zone" description="Découpez la parcelle en secteurs irrigués." />
          ) : (
            <ul className="divide-y divide-line">
              {p.zones.map((z) => (
                <li key={z.id} className="flex items-center justify-between gap-3 px-5 py-3.5">
                  <div>
                    <Link to={`/zones/${z.id}`} className="text-sm font-medium hover:text-leaf-600 hover:underline">{z.nom}</Link>
                    <p className="text-xs text-muted">{z.type_irrigation_label} · {formatNumber(z.superficie, 2)} ha</p>
                  </div>
                  <p className="text-xs text-muted">{z.capteurs_count} capteur(s) · {z.electrovannes_count} vanne(s)</p>
                </li>
              ))}
            </ul>
          )}
        </Card>

        <Card>
          <CardHeader title="Cultures" subtitle={`${p.cultures.length} culture(s)`} action={<Button size="sm" variant="secondary" icon={Plus} onClick={() => setModal('culture')}>Culture</Button>} />
          {p.cultures.length === 0 ? (
            <EmptyState icon={Sprout} title="Aucune culture" />
          ) : (
            <ul className="divide-y divide-line">
              {p.cultures.map((c) => (
                <li key={c.id} className="flex items-center justify-between gap-3 px-5 py-3.5">
                  <div>
                    <p className="text-sm font-medium">{c.nom} <span className="font-normal text-muted">{c.variete}</span></p>
                    <p className="text-xs text-muted">Plantée le {formatDate(c.date_plantation)}{c.zone ? ` · ${c.zone.nom}` : ''}</p>
                  </div>
                  <Badge tone={statutCultureTone[c.statut]}>{c.statut_label}</Badge>
                </li>
              ))}
            </ul>
          )}
        </Card>
      </div>

      <div className="mt-5 grid gap-5 lg:grid-cols-2">
      <MeteoCard parcelleId={p.id} />
      <Card>
        <CardHeader title="Seuils d'irrigation" subtitle="Plages acceptables des mesures ; hors plage → alerte, sol trop sec → irrigation automatique." action={<Button size="sm" variant="secondary" icon={Plus} onClick={() => { setSeuil(null); setModal('seuil') }}>Seuil</Button>} />
        {!seuils.data?.length ? (
          <EmptyState icon={Gauge} title="Aucun seuil configuré" />
        ) : (
          <ul className="divide-y divide-line">
            {seuils.data.map((s) => (
              <li key={s.id} className="flex items-center gap-4 px-5 py-3">
                <p className="flex-1 text-sm font-medium">{s.grandeur_label}</p>
                <p className="font-mono text-sm">{s.valeur_min} – {s.valeur_max} {s.unite}</p>
                <Badge tone={s.actif ? 'green' : 'gray'}>{s.actif ? 'Actif' : 'Inactif'}</Badge>
                <RowActions onEdit={() => { setSeuil(s); setModal('seuil') }} onDelete={async () => { await seuilsService.remove(s.id); notify('Seuil supprimé.'); seuils.reload() }} />
              </li>
            ))}
          </ul>
        )}
      </Card>
      </div>

      {modal === 'seuil' && <SeuilFormModal parcelleId={p.id} seuil={seuil} onClose={close} onSaved={() => { close(); notify('Seuil enregistré.'); seuils.reload() }} />}
      {modal === 'edit' && <ParcelleFormModal open parcelle={p} onClose={close} onSaved={saved('Parcelle mise à jour.')} />}
      {modal === 'zone' && <ZoneFormModal open parcelleId={p.id} onClose={close} onSaved={saved('Zone créée.')} />}
      {modal === 'culture' && <CultureFormModal open parcelleId={p.id} onClose={close} onSaved={saved('Culture enregistrée.')} />}
      <ConfirmDialog
        open={modal === 'delete'}
        onClose={close}
        title="Supprimer la parcelle ?"
        message={`« ${p.nom} » et toutes ses données associées seront supprimées.`}
        onConfirm={async () => {
          await parcellesService.remove(p.id)
          notify('Parcelle supprimée.')
          navigate('/parcelles', { replace: true })
        }}
      />
    </>
  )
}

function Fact({ label, value, mono }) {
  return (
    <Card className="p-4">
      <p className="text-xs font-medium text-muted">{label}</p>
      <div className={`mt-1.5 text-[15px] font-medium ${mono ? 'font-mono text-sm' : ''}`}>{value}</div>
    </Card>
  )
}
