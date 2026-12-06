import { useState } from 'react'
import { Download, FileSpreadsheet, FileText, Plus } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import DataTable from '@/components/ui/DataTable.jsx'
import Badge from '@/components/ui/Badge.jsx'
import Button from '@/components/ui/Button.jsx'
import Modal from '@/components/ui/Modal.jsx'
import Alert from '@/components/ui/Alert.jsx'
import RowActions from '@/components/ui/RowActions.jsx'
import { Field, Input, Select } from '@/components/ui/FormField.jsx'
import useFetch from '@/hooks/useFetch.js'
import useForm from '@/hooks/useForm.js'
import { useToast } from '@/contexts/ToastContext.jsx'
import { rapportsService } from '@/services/rapportsService.js'
import { parcellesService } from '@/services/parcellesService.js'
import { errorMessage, formatDate, formatDateTime } from '@/utils/format.js'

/** Use case « Générer un rapport ». */
export default function RapportsPage() {
  const notify = useToast()
  const { data, loading, error, reload } = useFetch(() => rapportsService.list())
  const [creating, setCreating] = useState(false)
  const [downloading, setDownloading] = useState(null)

  async function download(r) {
    setDownloading(r.id)
    try {
      await rapportsService.telecharger(r)
    } catch (e) {
      notify(errorMessage(e), 'error')
    } finally {
      setDownloading(null)
    }
  }

  const columns = [
    {
      key: 'periode',
      header: 'Période',
      render: (r) => (
        <div className="flex items-center gap-3">
          <span className={`flex size-9 items-center justify-center rounded-lg ${r.format === 'PDF' ? 'bg-alert-50 text-alert-500' : 'bg-leaf-50 text-leaf-600'}`}>
            {r.format === 'PDF' ? <FileText className="size-4" /> : <FileSpreadsheet className="size-4" />}
          </span>
          <span className="font-medium">{formatDate(r.periode_debut)} → {formatDate(r.periode_fin)}</span>
        </div>
      ),
    },
    { key: 'parcelles', header: 'Parcelles couvertes', render: (r) => <span className="text-sm text-muted">{r.parcelles.map((p) => p.nom).join(', ')}</span> },
    { key: 'format', header: 'Format', render: (r) => <Badge tone={r.format === 'PDF' ? 'red' : 'green'}>{r.format}</Badge> },
    { key: 'date', header: 'Généré le', render: (r) => formatDateTime(r.date_generation) },
    {
      key: 'actions',
      header: '',
      render: (r) => (
        <div className="flex items-center justify-end gap-1">
          <Button size="sm" variant="secondary" icon={Download} loading={downloading === r.id} onClick={() => download(r)}>Télécharger</Button>
          <RowActions onDelete={async () => { await rapportsService.remove(r.id); notify('Rapport supprimé.'); reload() }} />
        </div>
      ),
    },
  ]

  return (
    <>
      <PageHeader
        eyebrow="Supervision"
        title="Rapports"
        description="Synthèse de la consommation d'eau, des sessions et des alertes par parcelle, exportable en PDF ou CSV."
        actions={<Button icon={Plus} onClick={() => setCreating(true)}>Générer un rapport</Button>}
      />
      <Card>
        <DataTable columns={columns} rows={data?.data} loading={loading} error={error} onRetry={reload}
          empty={{ icon: FileText, title: 'Aucun rapport', description: 'Générez votre premier rapport d’irrigation.' }} />
      </Card>
      {creating && <RapportModal onClose={() => setCreating(false)} onSaved={async (r) => { setCreating(false); notify('Rapport généré.'); reload(); await download(r) }} />}
    </>
  )
}

function RapportModal({ onClose, onSaved }) {
  const { data: parcelles } = useFetch(() => parcellesService.options())
  const iso = (d) => d.toISOString().slice(0, 10)
  const form = useForm({ periode_debut: iso(new Date(Date.now() - 30 * 864e5)), periode_fin: iso(new Date()), format: 'PDF', parcelle_ids: [] })
  const ids = form.values.parcelle_ids
  const toggle = (id) => form.set('parcelle_ids', ids.includes(id) ? ids.filter((x) => x !== id) : [...ids, id])
  const save = form.submit(async (v) => onSaved(await rapportsService.create(v)))

  return (
    <Modal open onClose={onClose} title="Générer un rapport" description="Le fichier est calculé à partir des données enregistrées en base."
      footer={<><Button variant="secondary" onClick={onClose}>Annuler</Button><Button type="submit" form="rapport-form" loading={form.submitting} icon={Download}>Générer et télécharger</Button></>}>
      <form id="rapport-form" onSubmit={save} className="grid gap-4 sm:grid-cols-3" noValidate>
        {form.message && <Alert tone="error" className="sm:col-span-3">{form.message}</Alert>}
        <Field label="Du" htmlFor="periode_debut" error={form.errors.periode_debut} required><Input {...form.bind('periode_debut')} type="date" /></Field>
        <Field label="Au" htmlFor="periode_fin" error={form.errors.periode_fin} required><Input {...form.bind('periode_fin')} type="date" /></Field>
        <Field label="Format" htmlFor="format" error={form.errors.format} required>
          <Select {...form.bind('format')}><option value="PDF">PDF</option><option value="CSV">CSV (Excel)</option></Select>
        </Field>
        <Field label="Parcelles" error={form.errors.parcelle_ids ?? form.errors['parcelle_ids.0']} required className="sm:col-span-3">
          <div className="mb-2 flex gap-3 text-xs">
            <button type="button" className="font-medium text-leaf-600 hover:underline" onClick={() => form.set('parcelle_ids', parcelles?.map((p) => p.id) ?? [])}>Tout sélectionner</button>
            <button type="button" className="text-muted hover:underline" onClick={() => form.set('parcelle_ids', [])}>Aucune</button>
          </div>
          <div className="grid gap-2 sm:grid-cols-2">
            {parcelles?.map((p) => (
              <label key={p.id} className={`flex cursor-pointer items-center gap-2.5 rounded-lg border px-3 py-2 text-sm ${ids.includes(p.id) ? 'border-leaf-400 bg-leaf-50' : 'border-line'}`}>
                <input type="checkbox" className="accent-leaf-500" checked={ids.includes(p.id)} onChange={() => toggle(p.id)} />
                {p.nom}
              </label>
            ))}
          </div>
        </Field>
      </form>
    </Modal>
  )
}
