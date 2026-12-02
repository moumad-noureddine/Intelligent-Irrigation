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
