import http from './http.js'
import { cleanParams } from './query.js'

/** REST client for /api/zones (Laravel ZoneIrrigationController). */
export const zonesService = {
  list: (params) => http.get('/zones', { params: cleanParams(params) }).then((r) => r.data),
  options: (parcelleId) =>
    http.get('/zones', { params: cleanParams({ per_page: 100, parcelle_id: parcelleId }) }).then((r) => r.data.data),
  get: (id) => http.get(`/zones/${id}`).then((r) => r.data.data),
  create: (payload) => http.post('/zones', payload).then((r) => r.data.data),
  update: (id, payload) => http.put(`/zones/${id}`, payload).then((r) => r.data.data),
  remove: (id) => http.delete(`/zones/${id}`),
}
