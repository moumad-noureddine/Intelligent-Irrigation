import http from './http.js'
import { cleanParams } from './query.js'

/** REST client for /api/parcelles (Laravel ParcelleController). */
export const parcellesService = {
  list: (params) => http.get('/parcelles', { params: cleanParams(params) }).then((r) => r.data),
  /** All plots of the user, for select inputs. */
  options: () => http.get('/parcelles', { params: { per_page: 100 } }).then((r) => r.data.data),
  get: (id) => http.get(`/parcelles/${id}`).then((r) => r.data.data),
  create: (payload) => http.post('/parcelles', payload).then((r) => r.data.data),
  update: (id, payload) => http.put(`/parcelles/${id}`, payload).then((r) => r.data.data),
  remove: (id) => http.delete(`/parcelles/${id}`),
}
