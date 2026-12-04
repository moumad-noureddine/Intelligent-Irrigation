import http from './http.js'
import { cleanParams } from './query.js'

/** REST client for /api/seuils. */
export const seuilsService = {
  list: (params) => http.get('/seuils', { params: cleanParams(params) }).then((r) => r.data),
  get: (id) => http.get(`/seuils/${id}`).then((r) => r.data.data),
  create: (payload) => http.post('/seuils', payload).then((r) => r.data.data),
  update: (id, payload) => http.put(`/seuils/${id}`, payload).then((r) => r.data.data),
  remove: (id) => http.delete(`/seuils/${id}`),
}
