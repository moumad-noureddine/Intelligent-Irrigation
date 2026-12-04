import useFetch from '@/hooks/useFetch.js'
import { zonesService } from '@/services/zonesService.js'
import { Select } from '@/components/ui/FormField.jsx'

/** <select> of the user's zones grouped by plot. */
export default function ZoneSelect({ placeholder = 'Sélectionner une zone…', ...props }) {
  const { data: zones } = useFetch(() => zonesService.options())
  const groups = (zones ?? []).reduce((acc, z) => {
    const key = z.parcelle?.nom ?? '—'
    ;(acc[key] ??= []).push(z)
    return acc
  }, {})

  return (
    <Select {...props}>
      <option value="">{placeholder}</option>
      {Object.entries(groups).map(([parcelle, list]) => (
        <optgroup key={parcelle} label={parcelle}>
          {list.map((z) => <option key={z.id} value={z.id}>{z.nom}</option>)}
        </optgroup>
      ))}
    </Select>
  )
}
