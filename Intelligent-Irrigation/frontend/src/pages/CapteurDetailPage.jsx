import { useState } from 'react'
import { Link, useParams } from 'react-router'
import { ArrowLeft, Plus } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card, CardHeader } from '@/components/ui/Card.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import ErrorState from '@/components/ui/ErrorState.jsx'
import Modal from '@/components/ui/Modal.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input } from '@/components/ui/FormField.jsx'
import SimulationNotice from '@/components/ui/SimulationNotice.jsx'
import SensorChart from '@/components/charts/SensorChart.jsx'
import { sensorMeta } from '@/features/capteurs/sensorMeta.js'
import useFetch from '@/hooks/useFetch.js'
import useForm from '@/hooks/useForm.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { capteursService } from '@/services/capteursService.js'
import { seuilsService } from '@/services/seuilsService.js'
import { formatDateTime, formatNumber } from '@/utils/format.js'
import { ETATS_CAPTEUR, toneFor } from '@/utils/labels.js'

const PERIODES = [['24h', '24 h'], ['7j', '7 jours'], ['30j', '30 jours']]

export default function CapteurDetailPage() {
  const { id } = useParams()
  const notify = useToast()
  const [periode, setPeriode] = useState('7j')
  const [adding, setAdding] = useState(false)
  const { data: c, error } = useFetch(() => capteursService.get(id), [id])
  const series = useFetch(() => capteursService.mesures(id, periode), [id, periode])
  const { data: seuils } = useFetch(() => (c ? seuilsService.list({ parcelle_id: c.zone.parcelle.id }).then((r) => r.data) : Promise.resolve([])), [c?.id])

  if (error) return <Card><ErrorState error={error} /></Card>
  if (!c) return <div className="flex justify-center py-20"><Spinner /></div>

  const meta = sensorMeta[c.type]
  const seuil = seuils?.find((s) => s.grandeur === c.type && s.actif)
  const stats = series.data?.stats

  return (
    <>
      <Link to="/capteurs" className="mb-4 inline-flex items-center gap-1.5 text-sm text-muted hover:text-ink"><ArrowLeft className="size-4" /> Capteurs</Link>
      <PageHeader
        eyebrow={`${c.zone.parcelle?.nom} · ${c.zone.nom}`}
        title={<span className="flex items-center gap-3"><span className={`flex size-10 items-center justify-center rounded-xl ${meta.tone}`}><meta.icon className="size-5" /></span>{c.type_label} <span className="font-mono text-lg font-normal text-muted">{c.reference}</span></span>}
        actions={<><Badge tone={toneFor(ETATS_CAPTEUR, c.etat)} dot>{c.etat_label}</Badge><Button variant="secondary" icon={Plus} onClick={() => setAdding(true)}>Saisir une mesure</Button></>}
      />

      <div className="mb-5 grid grid-cols-2 gap-4 lg:grid-cols-4">
        {[
          ['Dernière valeur', c.derniere_mesure?.valeur],
          ['Minimum', stats?.min],
          ['Moyenne', stats?.moyenne],
          ['Maximum', stats?.max],
        ].map(([label, v]) => (
          <Card key={label} className="p-4">
            <p className="text-xs font-medium text-muted">{label}</p>
            <p className="mt-1 font-mono text-xl">{formatNumber(v, 1)} <span className="text-sm text-muted">{c.unite}</span></p>
          </Card>
        ))}
      </div>

      <Card>
        <CardHeader
          title="Historique des mesures"
          subtitle={`${stats?.nombre ?? 0} relevé(s)${seuil ? ` · seuil ${seuil.valeur_min}–${seuil.valeur_max} ${seuil.unite}` : ''}`}
          action={
            <div className="flex rounded-lg bg-canvas p-0.5">
              {PERIODES.map(([value, label]) => (
                <button key={value} onClick={() => setPeriode(value)} className={`rounded-md px-3 py-1 text-xs font-medium ${periode === value ? 'bg-surface text-ink shadow-sm' : 'text-muted'}`}>{label}</button>
              ))}
            </div>
          }
        />
        <div className="p-4">
          {series.loading && !series.data ? <div className="flex h-[280px] items-center justify-center"><Spinner /></div>
            : series.data?.data.length ? <SensorChart data={series.data.data} unite={c.unite} stroke={meta.stroke} seuil={seuil} />
            : <p className="py-20 text-center text-sm text-muted">Aucune mesure sur la période.</p>}
        </div>
        <div className="border-t border-line p-4">
          <SimulationNotice />
        </div>
      </Card>

      {series.data?.data.length > 0 && (
        <Card className="mt-5">
          <CardHeader title="Derniers relevés" />
          <ul className="divide-y divide-line">
            {series.data.data.slice(-8).reverse().map((m) => (
              <li key={m.id} className="flex items-center justify-between px-5 py-2.5 text-sm">
                <span className="text-muted">{formatDateTime(m.horodatage)}</span>
                <span className="flex items-center gap-3"><Badge tone={m.source === 'manuelle' ? 'blue' : 'amber'}>{m.source}</Badge><span className="w-20 text-right font-mono">{formatNumber(m.valeur, 2)} {c.unite}</span></span>
              </li>
            ))}
          </ul>
        </Card>
      )}

      {adding && <MesureModal capteur={c} onClose={() => setAdding(false)} onSaved={(r) => { setAdding(false); notify(r.alerte ? `Mesure enregistrée — alerte : ${r.alerte}` : 'Mesure enregistrée.', r.alerte ? 'error' : 'success'); series.reload() }} />}
    </>
  )
}

function MesureModal({ capteur, onClose, onSaved }) {
  const form = useForm({ valeur: '' })
  const save = form.submit(async (v) => onSaved(await capteursService.ajouterMesure(capteur.id, v)))
  return (
    <Modal open onClose={onClose} size="sm" title="Saisie manuelle" description="La mesure est enregistrée avec la source « manuelle » et comparée aux seuils."
      footer={<><Button variant="secondary" onClick={onClose}>Annuler</Button><Button type="submit" form="mesure-form" loading={form.submitting}>Enregistrer</Button></>}>
      <form id="mesure-form" onSubmit={save} noValidate>
        {form.message && <Alert tone="error" className="mb-3">{form.message}</Alert>}
        <Field label={`Valeur (${capteur.unite})`} htmlFor="valeur" error={form.errors.valeur} required>
          <Input {...form.bind('valeur')} type="number" step="0.01" autoFocus />
        </Field>
      </form>
    </Modal>
  )
}
