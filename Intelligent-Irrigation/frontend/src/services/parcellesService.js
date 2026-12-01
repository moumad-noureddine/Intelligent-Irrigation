import http from './http.js'

export const parcellesService = {
  /** GET /api/parcelles */
  list: () => http.get('/parcelles').then((r) => r.data.data),
  /** GET /api/parcelles/{id} */
  get: (id) => http.get(`/parcelles/${id}`).then((r) => r.data.data),
}
