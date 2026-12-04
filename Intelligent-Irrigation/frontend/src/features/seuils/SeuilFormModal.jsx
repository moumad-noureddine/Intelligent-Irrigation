import Modal from '@/components/ui/Modal.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input, Select } from '@/components/ui/FormField.jsx'
import useForm from '@/hooks/useForm.js'
import { seuilsService } from '@/services/seuilsService.js'
import { TYPES_CAPTEUR } from '@/utils/labels.js'

/** Use case « Configurer les seuils ». */
export default function SeuilFormModal({ parcelleId, seuil, onClose, onSaved }) {
  const form = useForm({
    parcelle_id: parcelleId,
    grandeur: seuil?.grandeur ?? 'HUMIDITE_SOL',
    valeur_min: seuil?.valeur_min ?? '',
    valeur_max: seuil?.valeur_max ?? '',
    actif: seuil?.actif ?? true,
  })
  const unite = TYPES_CAPTEUR.find((t) => t.value === form.values.grandeur)?.unite

  const save = form.submit(async (v) => onSaved(seuil ? await seuilsService.update(seuil.id, v) : await seuilsService.create(v)))

  return (
    <Modal open onClose={onClose} size="sm" title={seuil ? 'Modifier le seuil' : 'Nouveau seuil'}
      description="Une mesure hors de cette plage génère une alerte ; un sol trop sec déclenche l'irrigation automatique."
      footer={<><Button variant="secondary" onClick={onClose}>Annuler</Button><Button type="submit" form="seuil-form" loading={form.submitting}>Enregistrer</Button></>}>
      <form id="seuil-form" onSubmit={save} className="grid grid-cols-2 gap-4" noValidate>
        {form.message && <Alert tone="error" className="col-span-2">{form.message}</Alert>}
        <Field label="Grandeur" htmlFor="grandeur" error={form.errors.grandeur} required className="col-span-2">
          <Select {...form.bind('grandeur')}>
            {TYPES_CAPTEUR.map((t) => <option key={t.value} value={t.value}>{t.label}</option>)}
          </Select>
        </Field>
        <Field label={`Minimum (${unite})`} htmlFor="valeur_min" error={form.errors.valeur_min} required>
          <Input {...form.bind('valeur_min')} type="number" step="0.1" />
        </Field>
        <Field label={`Maximum (${unite})`} htmlFor="valeur_max" error={form.errors.valeur_max} required>
          <Input {...form.bind('valeur_max')} type="number" step="0.1" />
        </Field>
        <label className="col-span-2 flex items-center gap-2 text-sm">
          <input type="checkbox" className="size-4 accent-leaf-500" {...form.bind('actif')} checked={form.values.actif} value={undefined} />
          Seuil actif
        </label>
      </form>
    </Modal>
  )
}
