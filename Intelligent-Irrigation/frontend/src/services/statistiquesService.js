import http from './http.js'

export const statistiquesService = {
  /** GET /api/statistiques?jours=7|30|90 */
  get: (jours = 30) => http.get('/statistiques', { params: { jours } }).then((r) => r.data),
}

export const meteoService = {
  /** GET /api/parcelles/{id}/meteo */
  get: (parcelleId, actualiser = false) =>
    http.get(`/parcelles/${parcelleId}/meteo`, { params: actualiser ? { actualiser: 1 } : {} }).then((r) => r.data),
}
