import Modal from '@/components/ui/Modal.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input, Select, Textarea } from '@/components/ui/FormField.jsx'
import useForm from '@/hooks/useForm.js'
import { parcellesService } from '@/services/parcellesService.js'
import { STATUTS_PARCELLE, TYPES_SOL } from '@/utils/labels.js'

const empty = { nom: '', localisation: '', superficie: '', type_sol: 'Sableux', latitude: '', longitude: '', statut: 'active', description: '' }

/** Create (parcelle = null) or edit a plot. Calls the Laravel API. */
export default function ParcelleFormModal({ open, onClose, parcelle, onSaved }) {
  const form = useForm(parcelle ? { ...empty, ...nullToEmpty(parcelle) } : empty)

  const save = form.submit(async (values) => {
    const payload = { ...values, latitude: values.latitude || null, longitude: values.longitude || null }
    const saved = parcelle ? await parcellesService.update(parcelle.id, payload) : await parcellesService.create(payload)
    onSaved(saved)
  })

  return (
    <Modal
      open={open}
      onClose={onClose}
      title={parcelle ? 'Modifier la parcelle' : 'Nouvelle parcelle'}
      description="Les informations sont enregistrées dans la base MySQL via l'API."
      footer={
        <>
          <Button variant="secondary" onClick={onClose}>Annuler</Button>
          <Button type="submit" form="parcelle-form" loading={form.submitting}>{parcelle ? 'Enregistrer' : 'Créer la parcelle'}</Button>
        </>
      }
    >
      <form id="parcelle-form" onSubmit={save} className="grid gap-4 sm:grid-cols-2" noValidate>
        {form.message && <Alert tone="error" className="sm:col-span-2">{form.message}</Alert>}
        <Field label="Nom" htmlFor="nom" error={form.errors.nom} required className="sm:col-span-2">
          <Input {...form.bind('nom')} placeholder="Ex. Serres Tomates Biougra" />
        </Field>
        <Field label="Localisation" htmlFor="localisation" error={form.errors.localisation} className="sm:col-span-2">
          <Input {...form.bind('localisation')} placeholder="Commune, province" />
        </Field>
        <Field label="Superficie (ha)" htmlFor="superficie" error={form.errors.superficie} required>
          <Input {...form.bind('superficie')} type="number" step="0.01" min="0" />
        </Field>
        <Field label="Type de sol" htmlFor="type_sol" error={form.errors.type_sol} required>
          <Select {...form.bind('type_sol')}>
            {TYPES_SOL.map((t) => <option key={t}>{t}</option>)}
          </Select>
        </Field>
        <Field label="Latitude" htmlFor="latitude" error={form.errors.latitude}>
          <Input {...form.bind('latitude')} type="number" step="0.0000001" placeholder="30.2147" />
        </Field>
        <Field label="Longitude" htmlFor="longitude" error={form.errors.longitude}>
          <Input {...form.bind('longitude')} type="number" step="0.0000001" placeholder="-9.3731" />
        </Field>
        <Field label="Statut" htmlFor="statut" error={form.errors.statut} required>
          <Select {...form.bind('statut')}>
            {STATUTS_PARCELLE.map((s) => <option key={s.value} value={s.value}>{s.label}</option>)}
          </Select>
        </Field>
        <Field label="Description" htmlFor="description" error={form.errors.description} className="sm:col-span-2">
          <Textarea {...form.bind('description')} />
        </Field>
      </form>
    </Modal>
  )
}

const nullToEmpty = (o) => Object.fromEntries(Object.entries(o).map(([k, v]) => [k, v ?? '']))
