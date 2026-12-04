import Modal from '@/components/ui/Modal.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input, Select } from '@/components/ui/FormField.jsx'
import ZoneSelect from '@/features/zones/ZoneSelect.jsx'
import useForm from '@/hooks/useForm.js'
import useFetch from '@/hooks/useFetch.js'
import { electrovannesService } from '@/services/electrovannesService.js'
import { programmationsService } from '@/services/programmationsService.js'
import { JOURS } from '@/utils/labels.js'
import { formatVolume } from '@/utils/format.js'

const today = () => new Date().toISOString().slice(0, 10)

/** Use case « Programmer l'irrigation ». */
export default function ProgrammationFormModal({ open, onClose, programmation: p, zoneId, onSaved }) {
  const form = useForm({
    zone_id: p?.zone_id ?? zoneId ?? '',
    nom: p?.nom ?? '',
    recurrence: p?.recurrence ?? 'hebdomadaire',
    jours_semaine: p?.recurrence === 'hebdomadaire' ? p.jours_semaine : [1, 3, 5],
    date_debut: p?.date_debut ?? today(),
    date_fin: p?.recurrence === 'hebdomadaire' ? (p.date_fin ?? '') : '',
    heure_debut: p?.heure_debut ?? '06:00',
    duree_minutes: p?.duree_minutes ?? 45,
    volume_cible_litres: p?.volume_cible_litres ?? '',
    electrovanne_ids: p?.electrovannes?.map((v) => v.id) ?? [],
    actif: p?.actif ?? true,
  })
  const { values: v, set } = form
  const { data: vannes } = useFetch(
    () => (v.zone_id ? electrovannesService.list({ zone_id: v.zone_id, per_page: 100 }).then((r) => r.data) : Promise.resolve([])),
    [v.zone_id],
  )

  const toggle = (key, id) => set(key, v[key].includes(id) ? v[key].filter((x) => x !== id) : [...v[key], id].sort())
  const debit = (vannes ?? []).filter((x) => v.electrovanne_ids.includes(x.id)).reduce((s, x) => s + x.debit_nominal, 0)

  const save = form.submit(async (values) => {
    const payload = {
      ...values,
      jours_semaine: values.recurrence === 'hebdomadaire' ? values.jours_semaine : null,
      date_fin: values.recurrence === 'hebdomadaire' && values.date_fin ? values.date_fin : null,
      volume_cible_litres: values.volume_cible_litres || null,
    }
    onSaved(p ? await programmationsService.update(p.id, payload) : await programmationsService.create(payload))
  })

  return (
    <Modal open={open} onClose={onClose} size="lg" title={p ? 'Modifier la programmation' : 'Nouvelle programmation'}
      description="Le moteur d'irrigation démarre automatiquement les sessions à l'heure prévue."
      footer={<><Button variant="secondary" onClick={onClose}>Annuler</Button><Button type="submit" form="prog-form" loading={form.submitting}>Enregistrer</Button></>}>
      <form id="prog-form" onSubmit={save} className="grid gap-4 sm:grid-cols-2" noValidate>
        {form.message && <Alert tone="error" className="sm:col-span-2">{form.message}</Alert>}
        <Field label="Nom" htmlFor="nom" error={form.errors.nom} required>
          <Input {...form.bind('nom')} placeholder="Arrosage matinal" />
        </Field>
        <Field label="Zone" htmlFor="zone_id" error={form.errors.zone_id} required>
          <ZoneSelect {...form.bind('zone_id')} onChange={(e) => form.setValues((x) => ({ ...x, zone_id: e.target.value, electrovanne_ids: [] }))} />
        </Field>

        <Field label="Électrovannes pilotées" error={form.errors.electrovanne_ids ?? form.errors['electrovanne_ids.0']} required className="sm:col-span-2">
          {!v.zone_id ? (
            <p className="text-sm text-faint">Choisissez d'abord une zone.</p>
          ) : vannes?.length === 0 ? (
            <p className="text-sm text-faint">Aucune électrovanne dans cette zone.</p>
          ) : (
            <div className="flex flex-wrap gap-2">
              {vannes?.map((x) => (
                <label key={x.id} className={`flex cursor-pointer items-center gap-2 rounded-lg border px-3 py-2 text-sm ${v.electrovanne_ids.includes(x.id) ? 'border-leaf-400 bg-leaf-50' : 'border-line'}`}>
                  <input type="checkbox" className="accent-leaf-500" checked={v.electrovanne_ids.includes(x.id)} onChange={() => toggle('electrovanne_ids', x.id)} />
                  {x.reference} <span className="text-xs text-muted">{x.debit_nominal} L/min</span>
                </label>
              ))}
            </div>
          )}
        </Field>

        <Field label="Récurrence" htmlFor="recurrence" error={form.errors.recurrence} required>
          <Select {...form.bind('recurrence')}>
            <option value="hebdomadaire">Hebdomadaire</option>
            <option value="unique">Une seule fois</option>
          </Select>
        </Field>
        <Field label={v.recurrence === 'unique' ? 'Date' : 'À partir du'} htmlFor="date_debut" error={form.errors.date_debut} required>
          <Input {...form.bind('date_debut')} type="date" />
        </Field>

        {v.recurrence === 'hebdomadaire' && (
          <>
            <Field label="Jours" error={form.errors.jours_semaine} required className="sm:col-span-2">
              <div className="flex flex-wrap gap-1.5">
                {JOURS.map((j) => (
                  <button type="button" key={j.value} onClick={() => toggle('jours_semaine', j.value)} aria-pressed={v.jours_semaine.includes(j.value)}
                    className={`h-9 w-12 rounded-lg text-sm font-medium transition-colors ${v.jours_semaine.includes(j.value) ? 'bg-leaf-500 text-white' : 'bg-canvas text-muted hover:bg-leaf-50'}`}>
                    {j.court}
                  </button>
                ))}
              </div>
            </Field>
            <Field label="Jusqu'au (optionnel)" htmlFor="date_fin" error={form.errors.date_fin}>
              <Input {...form.bind('date_fin')} type="date" />
            </Field>
          </>
        )}

        <Field label="Heure de début" htmlFor="heure_debut" error={form.errors.heure_debut} required>
          <Input {...form.bind('heure_debut')} type="time" />
        </Field>
        <Field label="Durée (minutes)" htmlFor="duree_minutes" error={form.errors.duree_minutes} required hint={debit ? `Volume estimé : ${formatVolume(debit * (v.duree_minutes || 0))}` : undefined}>
          <Input {...form.bind('duree_minutes')} type="number" min="1" max="480" />
        </Field>
        <Field label="Volume cible (L, optionnel)" htmlFor="volume_cible_litres" error={form.errors.volume_cible_litres}>
          <Input {...form.bind('volume_cible_litres')} type="number" min="0" step="1" />
        </Field>
      </form>
    </Modal>
  )
}
