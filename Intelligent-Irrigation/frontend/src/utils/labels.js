/** Enum values returned by the API with their French labels and badge tones. */
export const STATUTS_PARCELLE = [
  { value: 'active', label: 'Active', tone: 'green' },
  { value: 'en_jachere', label: 'En jachère', tone: 'amber' },
  { value: 'inactive', label: 'Inactive', tone: 'gray' },
]
export const TYPES_IRRIGATION = [
  { value: 'goutte_a_goutte', label: 'Goutte-à-goutte' },
  { value: 'aspersion', label: 'Aspersion' },
  { value: 'pivot', label: 'Pivot' },
  { value: 'gravitaire', label: 'Gravitaire' },
]
export const STATUTS_CULTURE = [
  { value: 'planifiee', label: 'Planifiée', tone: 'blue' },
  { value: 'en_croissance', label: 'En croissance', tone: 'green' },
  { value: 'recoltee', label: 'Récoltée', tone: 'gray' },
  { value: 'abandonnee', label: 'Abandonnée', tone: 'red' },
]
export const TYPES_SOL = ['Sableux', 'Sablo-limoneux', 'Limoneux', 'Limono-argileux', 'Argileux', 'Argilo-calcaire']

const toneOf = (list) => Object.fromEntries(list.map((x) => [x.value, x.tone]))
export const statutParcelleTone = toneOf(STATUTS_PARCELLE)
export const statutCultureTone = toneOf(STATUTS_CULTURE)
