const nf = (digits = 0) => new Intl.NumberFormat('fr-FR', { maximumFractionDigits: digits, minimumFractionDigits: 0 })

export const formatNumber = (value, digits = 1) => (value == null ? '—' : nf(digits).format(value))

export const formatDate = (value) =>
  value ? new Date(value).toLocaleDateString('fr-FR', { day: '2-digit', month: 'short', year: 'numeric' }) : '—'

export const formatDateTime = (value) =>
  value
    ? new Date(value).toLocaleString('fr-FR', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' })
    : '—'

/** Extract a readable message from an Axios error. */
export function errorMessage(error) {
  if (!error) return null
  if (!error.response) return "Impossible de joindre l'API Laravel. Vérifiez que le serveur est démarré."
  return error.response.data?.message ?? `Erreur ${error.response.status}`
}

/** Map a Laravel 422 response to { field: firstMessage }. */
export function fieldErrors(error) {
  const errors = error?.response?.status === 422 ? error.response.data.errors : null
  if (!errors) return {}
  return Object.fromEntries(Object.entries(errors).map(([field, messages]) => [field, messages[0]]))
}

/** Liters → "1 250 L" or "12,4 m³". */
export function formatVolume(litres) {
  if (litres == null) return '—'
  return litres >= 10000 ? `${formatNumber(litres / 1000, 1)} m³` : `${formatNumber(litres, 0)} L`
}

export const formatTime = (value) => (value ? new Date(value).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }) : '—')

/** "dans 3 h", "il y a 2 j"… */
export function formatRelative(value) {
  if (!value) return '—'
  const diff = (new Date(value).getTime() - Date.now()) / 1000
  const rtf = new Intl.RelativeTimeFormat('fr', { numeric: 'auto' })
  const abs = Math.abs(diff)
  if (abs < 3600) return rtf.format(Math.round(diff / 60), 'minute')
  if (abs < 86400) return rtf.format(Math.round(diff / 3600), 'hour')
  return rtf.format(Math.round(diff / 86400), 'day')
}

export const formatDuration = (minutes) =>
  minutes == null ? '—' : minutes < 60 ? `${minutes} min` : `${Math.floor(minutes / 60)} h ${String(minutes % 60).padStart(2, '0')}`

/** Format for <input type="datetime-local"> */
export const toLocalInput = (date) => {
  const d = new Date(date)
  d.setMinutes(d.getMinutes() - d.getTimezoneOffset())
  return d.toISOString().slice(0, 16)
}
