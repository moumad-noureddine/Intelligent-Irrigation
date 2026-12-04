import Modal from '@/components/ui/Modal.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input, Select } from '@/components/ui/FormField.jsx'
import ZoneSelect from '@/features/zones/ZoneSelect.jsx'
import useForm from '@/hooks/useForm.js'
import { electrovannesService } from '@/services/electrovannesService.js'

export default function ElectrovanneFormModal({ open, onClose, vanne, zoneId, onSaved }) {
  const form = useForm({
    zone_id: vanne?.zone_id ?? zoneId ?? '',
    reference: vanne?.reference ?? '',
    debit_nominal: vanne?.debit_nominal ?? '',
    etat: vanne?.etat === 'EN_DEFAUT' ? 'EN_DEFAUT' : 'FERMEE',
  })

  const save = form.submit(async (v) => onSaved(vanne ? await electrovannesService.update(vanne.id, v) : await electrovannesService.create(v)))

  return (
    <Modal open={open} onClose={onClose} title={vanne ? "Modifier l'électrovanne" : 'Nouvelle électrovanne'}
      footer={<><Button variant="secondary" onClick={onClose}>Annuler</Button><Button type="submit" form="vanne-form" loading={form.submitting}>Enregistrer</Button></>}>
      <form id="vanne-form" onSubmit={save} className="grid gap-4 sm:grid-cols-2" noValidate>
        {form.message && <Alert tone="error" className="sm:col-span-2">{form.message}</Alert>}
        <Field label="Zone" htmlFor="zone_id" error={form.errors.zone_id} required className="sm:col-span-2">
          <ZoneSelect {...form.bind('zone_id')} />
        </Field>
        <Field label="Référence" htmlFor="reference" error={form.errors.reference} required>
          <Input {...form.bind('reference')} placeholder="EV-001-1" />
        </Field>
        <Field label="Débit nominal (L/min)" htmlFor="debit_nominal" error={form.errors.debit_nominal} required>
          <Input {...form.bind('debit_nominal')} type="number" step="0.1" min="0" />
        </Field>
        <Field label="État" htmlFor="etat" error={form.errors.etat} required hint="L'état « ouverte » est piloté par les sessions d'irrigation." className="sm:col-span-2">
          <Select {...form.bind('etat')}>
            <option value="FERMEE">Fermée (opérationnelle)</option>
            <option value="EN_DEFAUT">En défaut</option>
          </Select>
        </Field>
      </form>
    </Modal>
  )
}
