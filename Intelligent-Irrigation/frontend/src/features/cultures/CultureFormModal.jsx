import Modal from '@/components/ui/Modal.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input, Select, Textarea } from '@/components/ui/FormField.jsx'
import useForm from '@/hooks/useForm.js'
import useFetch from '@/hooks/useFetch.js'
import { parcellesService } from '@/services/parcellesService.js'
import { zonesService } from '@/services/zonesService.js'
import { culturesService } from '@/services/culturesService.js'
import { STATUTS_CULTURE } from '@/utils/labels.js'

/** Create or edit a crop; zones are filtered by the selected plot. */
export default function CultureFormModal({ open, onClose, culture, parcelleId, onSaved }) {
  const { data: parcelles } = useFetch(() => parcellesService.options())
  const form = useForm({
    parcelle_id: culture?.parcelle_id ?? parcelleId ?? '',
    zone_id: culture?.zone_id ?? '',
    nom: culture?.nom ?? '',
    variete: culture?.variete ?? '',
    date_plantation: culture?.date_plantation ?? new Date().toISOString().slice(0, 10),
    date_recolte_prevue: culture?.date_recolte_prevue ?? '',
    statut: culture?.statut ?? 'en_croissance',
    besoin_eau_journalier: culture?.besoin_eau_journalier ?? '',
    notes: culture?.notes ?? '',
  })
  const { data: zones } = useFetch(
    () => (form.values.parcelle_id ? zonesService.options(form.values.parcelle_id) : Promise.resolve([])),
    [form.values.parcelle_id],
  )

  const save = form.submit(async (values) => {
    const payload = {
      ...values,
      zone_id: values.zone_id || null,
      date_recolte_prevue: values.date_recolte_prevue || null,
      besoin_eau_journalier: values.besoin_eau_journalier || null,
    }
    const saved = culture ? await culturesService.update(culture.id, payload) : await culturesService.create(payload)
    onSaved(saved)
  })

  return (
    <Modal
      open={open}
      onClose={onClose}
      title={culture ? 'Modifier la culture' : 'Nouvelle culture'}
      footer={
        <>
          <Button variant="secondary" onClick={onClose}>Annuler</Button>
          <Button type="submit" form="culture-form" loading={form.submitting}>Enregistrer</Button>
        </>
      }
    >
      <form id="culture-form" onSubmit={save} className="grid gap-4 sm:grid-cols-2" noValidate>
        {form.message && <Alert tone="error" className="sm:col-span-2">{form.message}</Alert>}
        <Field label="Parcelle" htmlFor="parcelle_id" error={form.errors.parcelle_id} required>
          <Select {...form.bind('parcelle_id')} onChange={(e) => form.setValues((v) => ({ ...v, parcelle_id: e.target.value, zone_id: '' }))} disabled={Boolean(parcelleId)}>
            <option value="">Sélectionner…</option>
            {parcelles?.map((p) => <option key={p.id} value={p.id}>{p.nom}</option>)}
          </Select>
        </Field>
        <Field label="Zone" htmlFor="zone_id" error={form.errors.zone_id} hint="Optionnel">
          <Select {...form.bind('zone_id')} disabled={!form.values.parcelle_id}>
            <option value="">Toute la parcelle</option>
            {zones?.map((z) => <option key={z.id} value={z.id}>{z.nom}</option>)}
          </Select>
        </Field>
        <Field label="Culture" htmlFor="nom" error={form.errors.nom} required>
          <Input {...form.bind('nom')} placeholder="Ex. Tomate" />
        </Field>
        <Field label="Variété" htmlFor="variete" error={form.errors.variete}>
          <Input {...form.bind('variete')} />
        </Field>
        <Field label="Date de plantation" htmlFor="date_plantation" error={form.errors.date_plantation} required>
          <Input {...form.bind('date_plantation')} type="date" />
        </Field>
        <Field label="Récolte prévue" htmlFor="date_recolte_prevue" error={form.errors.date_recolte_prevue}>
          <Input {...form.bind('date_recolte_prevue')} type="date" />
        </Field>
        <Field label="Statut" htmlFor="statut" error={form.errors.statut} required>
          <Select {...form.bind('statut')}>
            {STATUTS_CULTURE.map((s) => <option key={s.value} value={s.value}>{s.label}</option>)}
          </Select>
        </Field>
        <Field label="Besoin en eau (mm/jour)" htmlFor="besoin_eau_journalier" error={form.errors.besoin_eau_journalier}>
          <Input {...form.bind('besoin_eau_journalier')} type="number" step="0.1" min="0" />
        </Field>
        <Field label="Notes" htmlFor="notes" error={form.errors.notes} className="sm:col-span-2">
          <Textarea {...form.bind('notes')} />
        </Field>
      </form>
    </Modal>
  )
}
