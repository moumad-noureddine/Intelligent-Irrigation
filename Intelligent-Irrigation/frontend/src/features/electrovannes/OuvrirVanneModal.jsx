import { Play } from 'lucide-react'
import Modal from '@/components/ui/Modal.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input } from '@/components/ui/FormField.jsx'
import useForm from '@/hooks/useForm.js'
import { electrovannesService } from '@/services/electrovannesService.js'
import { formatVolume } from '@/utils/format.js'

/** Use case « Commander une vanne »: starts a manual irrigation session. */
export default function OuvrirVanneModal({ vanne, onClose, onStarted }) {
  const form = useForm({ duree_minutes: 30, notes: '' })
  const start = form.submit(async (v) =>
    onStarted(await electrovannesService.ouvrir(vanne.id, { duree_minutes: v.duree_minutes || null, notes: v.notes || null })),
  )

  return (
    <Modal open onClose={onClose} size="sm" title={`Démarrer l'irrigation — ${vanne.reference}`}
      description={`${vanne.zone?.nom} · ${vanne.debit_nominal} L/min`}
      footer={<><Button variant="secondary" onClick={onClose}>Annuler</Button><Button type="submit" form="ouvrir-form" icon={Play} loading={form.submitting}>Démarrer</Button></>}>
      <form id="ouvrir-form" onSubmit={start} className="space-y-4" noValidate>
        {form.message && <Alert tone="error">{form.message}</Alert>}
        <Field label="Durée (minutes)" htmlFor="duree_minutes" error={form.errors.duree_minutes} hint={`Volume estimé : ${formatVolume((form.values.duree_minutes || 0) * vanne.debit_nominal)}. Laisser vide pour un arrêt manuel.`}>
          <Input {...form.bind('duree_minutes')} type="number" min="1" max="480" />
        </Field>
        <Field label="Note" htmlFor="notes" error={form.errors.notes}>
          <Input {...form.bind('notes')} placeholder="Motif de l'irrigation" />
        </Field>
        <p className="text-xs text-muted">L'ouverture est enregistrée comme opération logicielle ; aucune vanne physique n'est actionnée.</p>
      </form>
    </Modal>
  )
}
