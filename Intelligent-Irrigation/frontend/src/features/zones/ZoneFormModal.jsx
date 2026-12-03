import Modal from '@/components/ui/Modal.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input, Select, Textarea } from '@/components/ui/FormField.jsx'
import useForm from '@/hooks/useForm.js'
import useFetch from '@/hooks/useFetch.js'
import { parcellesService } from '@/services/parcellesService.js'
import { zonesService } from '@/services/zonesService.js'
import { TYPES_IRRIGATION } from '@/utils/labels.js'

/** Create or edit an irrigation zone. */
export default function ZoneFormModal({ open, onClose, zone, parcelleId, onSaved }) {
  const { data: parcelles } = useFetch(() => parcellesService.options())
  const form = useForm({
    parcelle_id: zone?.parcelle_id ?? parcelleId ?? '',
    nom: zone?.nom ?? '',
    superficie: zone?.superficie ?? '',
    type_irrigation: zone?.type_irrigation ?? 'goutte_a_goutte',
    description: zone?.description ?? '',
  })

  const save = form.submit(async (values) => {
    const payload = { ...values, superficie: values.superficie || null }
    const saved = zone ? await zonesService.update(zone.id, payload) : await zonesService.create(payload)
    onSaved(saved)
  })

  return (
    <Modal
      open={open}
      onClose={onClose}
      title={zone ? 'Modifier la zone' : "Nouvelle zone d'irrigation"}
      footer={
        <>
          <Button variant="secondary" onClick={onClose}>Annuler</Button>
          <Button type="submit" form="zone-form" loading={form.submitting}>Enregistrer</Button>
        </>
      }
    >
      <form id="zone-form" onSubmit={save} className="grid gap-4 sm:grid-cols-2" noValidate>
        {form.message && <Alert tone="error" className="sm:col-span-2">{form.message}</Alert>}
        <Field label="Parcelle" htmlFor="parcelle_id" error={form.errors.parcelle_id} required className="sm:col-span-2">
          <Select {...form.bind('parcelle_id')} disabled={Boolean(parcelleId)}>
            <option value="">Sélectionner…</option>
            {parcelles?.map((p) => <option key={p.id} value={p.id}>{p.nom} ({p.superficie} ha)</option>)}
          </Select>
        </Field>
        <Field label="Nom de la zone" htmlFor="nom" error={form.errors.nom} required className="sm:col-span-2">
          <Input {...form.bind('nom')} placeholder="Ex. Serre A, Bloc Nord…" />
        </Field>
        <Field label="Superficie (ha)" htmlFor="superficie" error={form.errors.superficie}>
          <Input {...form.bind('superficie')} type="number" step="0.01" min="0" />
        </Field>
        <Field label="Technique d'irrigation" htmlFor="type_irrigation" error={form.errors.type_irrigation} required>
          <Select {...form.bind('type_irrigation')}>
            {TYPES_IRRIGATION.map((t) => <option key={t.value} value={t.value}>{t.label}</option>)}
          </Select>
        </Field>
        <Field label="Description" htmlFor="description" error={form.errors.description} className="sm:col-span-2">
          <Textarea {...form.bind('description')} />
        </Field>
      </form>
    </Modal>
  )
}
