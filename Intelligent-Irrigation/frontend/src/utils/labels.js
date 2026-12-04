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

export const TYPES_CAPTEUR = [
  { value: 'HUMIDITE_SOL', label: 'Humidité du sol', unite: '%' },
  { value: 'TEMPERATURE', label: 'Température', unite: '°C' },
  { value: 'HUMIDITE_AIR', label: "Humidité de l'air", unite: '%' },
  { value: 'DEBIT', label: 'Débit', unite: 'L/min' },
  { value: 'PLUVIOMETRE', label: 'Pluviomètre', unite: 'mm' },
]
export const ETATS_CAPTEUR = [
  { value: 'ACTIF', label: 'Actif', tone: 'green' },
  { value: 'HORS_LIGNE', label: 'Hors ligne', tone: 'gray' },
  { value: 'EN_MAINTENANCE', label: 'En maintenance', tone: 'amber' },
  { value: 'EN_DEFAUT', label: 'En défaut', tone: 'red' },
]
export const ETATS_VANNE = [
  { value: 'OUVERTE', label: 'Ouverte', tone: 'blue' },
  { value: 'FERMEE', label: 'Fermée', tone: 'gray' },
  { value: 'EN_DEFAUT', label: 'En défaut', tone: 'red' },
]
export const MODES_IRRIGATION = [
  { value: 'MANUEL', label: 'Manuel', tone: 'gray' },
  { value: 'PROGRAMME', label: 'Programmé', tone: 'green' },
  { value: 'AUTOMATIQUE', label: 'Automatique', tone: 'blue' },
]
export const STATUTS_SESSION = [
  { value: 'EN_COURS', label: 'En cours', tone: 'blue' },
  { value: 'TERMINEE', label: 'Terminée', tone: 'green' },
  { value: 'INTERROMPUE', label: 'Interrompue', tone: 'amber' },
  { value: 'ECHEC', label: 'Échec', tone: 'red' },
]
export const GRAVITES = [
  { value: 'INFO', label: 'Information', tone: 'blue' },
  { value: 'AVERTISSEMENT', label: 'Avertissement', tone: 'amber' },
  { value: 'CRITIQUE', label: 'Critique', tone: 'red' },
]
export const JOURS = [
  { value: 1, court: 'Lun', label: 'Lundi' },
  { value: 2, court: 'Mar', label: 'Mardi' },
  { value: 3, court: 'Mer', label: 'Mercredi' },
  { value: 4, court: 'Jeu', label: 'Jeudi' },
  { value: 5, court: 'Ven', label: 'Vendredi' },
  { value: 6, court: 'Sam', label: 'Samedi' },
  { value: 7, court: 'Dim', label: 'Dimanche' },
]

export const toneFor = (list, value) => list.find((x) => x.value === value)?.tone ?? 'gray'
