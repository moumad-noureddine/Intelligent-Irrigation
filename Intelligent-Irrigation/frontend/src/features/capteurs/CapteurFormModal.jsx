import Modal from '@/components/ui/Modal.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input, Select } from '@/components/ui/FormField.jsx'
import ZoneSelect from '@/features/zones/ZoneSelect.jsx'
import useForm from '@/hooks/useForm.js'
import { capteursService } from '@/services/capteursService.js'
import { ETATS_CAPTEUR, TYPES_CAPTEUR } from '@/utils/labels.js'

export default function CapteurFormModal({ open, onClose, capteur, zoneId, onSaved }) {
  const form = useForm({
    zone_id: capteur?.zone_id ?? zoneId ?? '',
    reference: capteur?.reference ?? '',
    type: capteur?.type ?? 'HUMIDITE_SOL',
    unite: capteur?.unite ?? '',
    etat: capteur?.etat ?? 'ACTIF',
    date_installation: capteur?.date_installation ?? '',
  })

  const save = form.submit(async (v) => {
    const payload = { ...v, unite: v.unite || null, date_installation: v.date_installation || null }
    onSaved(capteur ? await capteursService.update(capteur.id, payload) : await capteursService.create(payload))
  })

  const defaultUnit = TYPES_CAPTEUR.find((t) => t.value === form.values.type)?.unite

  return (
    <Modal open={open} onClose={onClose} title={capteur ? 'Modifier le capteur' : 'Nouveau capteur'}
      footer={<><Button variant="secondary" onClick={onClose}>Annuler</Button><Button type="submit" form="capteur-form" loading={form.submitting}>Enregistrer</Button></>}>
      <form id="capteur-form" onSubmit={save} className="grid gap-4 sm:grid-cols-2" noValidate>
        {form.message && <Alert tone="error" className="sm:col-span-2">{form.message}</Alert>}
        <Field label="Zone" htmlFor="zone_id" error={form.errors.zone_id} required className="sm:col-span-2">
          <ZoneSelect {...form.bind('zone_id')} />
        </Field>
        <Field label="Référence" htmlFor="reference" error={form.errors.reference} required>
          <Input {...form.bind('reference')} placeholder="CAP-001-HS" />
        </Field>
        <Field label="Type de mesure" htmlFor="type" error={form.errors.type} required>
          <Select {...form.bind('type')}>
            {TYPES_CAPTEUR.map((t) => <option key={t.value} value={t.value}>{t.label}</option>)}
          </Select>
        </Field>
        <Field label="Unité" htmlFor="unite" error={form.errors.unite} hint={`Par défaut : ${defaultUnit}`}>
          <Input {...form.bind('unite')} placeholder={defaultUnit} />
        </Field>
        <Field label="État" htmlFor="etat" error={form.errors.etat} required>
          <Select {...form.bind('etat')}>
            {ETATS_CAPTEUR.map((e) => <option key={e.value} value={e.value}>{e.label}</option>)}
          </Select>
        </Field>
        <Field label="Date d'installation" htmlFor="date_installation" error={form.errors.date_installation} className="sm:col-span-2">
          <Input {...form.bind('date_installation')} type="date" />
        </Field>
      </form>
    </Modal>
  )
}
