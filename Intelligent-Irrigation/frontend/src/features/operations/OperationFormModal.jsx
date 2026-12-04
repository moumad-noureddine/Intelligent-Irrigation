import Modal from '@/components/ui/Modal.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input, Select } from '@/components/ui/FormField.jsx'
import useForm from '@/hooks/useForm.js'
import useFetch from '@/hooks/useFetch.js'
import { electrovannesService } from '@/services/electrovannesService.js'
import { sessionsService } from '@/services/sessionsService.js'
import { toLocalInput } from '@/utils/format.js'

/** Records an irrigation operation that already took place. */
export default function OperationFormModal({ onClose, onSaved }) {
  const { data: vannes } = useFetch(() => electrovannesService.list({ per_page: 100 }).then((r) => r.data))
  const form = useForm({
    electrovanne_id: '',
    debut: toLocalInput(Date.now() - 2 * 3600e3),
    fin: toLocalInput(Date.now() - 3600e3),
    volume_eau_litres: '',
    notes: '',
  })

  const save = form.submit(async (v) =>
    onSaved(await sessionsService.create({ ...v, volume_eau_litres: v.volume_eau_litres || null, notes: v.notes || null })),
  )

  return (
    <Modal open onClose={onClose} title="Enregistrer une opération"
      description="Opération manuelle déjà réalisée. Sans volume saisi, il est calculé à partir du débit nominal."
      footer={<><Button variant="secondary" onClick={onClose}>Annuler</Button><Button type="submit" form="op-form" loading={form.submitting}>Enregistrer</Button></>}>
      <form id="op-form" onSubmit={save} className="grid gap-4 sm:grid-cols-2" noValidate>
        {form.message && <Alert tone="error" className="sm:col-span-2">{form.message}</Alert>}
        <Field label="Électrovanne" htmlFor="electrovanne_id" error={form.errors.electrovanne_id} required className="sm:col-span-2">
          <Select {...form.bind('electrovanne_id')}>
            <option value="">Sélectionner…</option>
            {vannes?.map((x) => <option key={x.id} value={x.id}>{x.reference} — {x.zone?.parcelle?.nom} / {x.zone?.nom}</option>)}
          </Select>
        </Field>
        <Field label="Début" htmlFor="debut" error={form.errors.debut} required>
          <Input {...form.bind('debut')} type="datetime-local" />
        </Field>
        <Field label="Fin" htmlFor="fin" error={form.errors.fin} required>
          <Input {...form.bind('fin')} type="datetime-local" />
        </Field>
        <Field label="Volume mesuré (L)" htmlFor="volume_eau_litres" error={form.errors.volume_eau_litres} hint="Optionnel">
          <Input {...form.bind('volume_eau_litres')} type="number" min="0" />
        </Field>
        <Field label="Note" htmlFor="notes" error={form.errors.notes}>
          <Input {...form.bind('notes')} />
        </Field>
      </form>
    </Modal>
  )
}
