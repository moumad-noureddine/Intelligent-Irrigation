import http from './http.js'
import { cleanParams } from './query.js'

/** REST client for /api/cultures (Laravel CultureController). */
export const culturesService = {
  list: (params) => http.get('/cultures', { params: cleanParams(params) }).then((r) => r.data),
  get: (id) => http.get(`/cultures/${id}`).then((r) => r.data.data),
  create: (payload) => http.post('/cultures', payload).then((r) => r.data.data),
  update: (id, payload) => http.put(`/cultures/${id}`, payload).then((r) => r.data.data),
  remove: (id) => http.delete(`/cultures/${id}`),
}
