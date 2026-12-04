import http from './http.js'
import { cleanParams } from './query.js'

/** REST client for /api/electrovannes. */
export const electrovannesService = {
  list: (params) => http.get('/electrovannes', { params: cleanParams(params) }).then((r) => r.data),
  get: (id) => http.get(`/electrovannes/${id}`).then((r) => r.data.data),
  create: (payload) => http.post('/electrovannes', payload).then((r) => r.data.data),
  update: (id, payload) => http.put(`/electrovannes/${id}`, payload).then((r) => r.data.data),
  remove: (id) => http.delete(`/electrovannes/${id}`),
}

/** POST /api/electrovannes/{id}/ouvrir — starts a MANUEL session (software state only). */
electrovannesService.ouvrir = (id, payload) => http.post(`/electrovannes/${id}/ouvrir`, payload).then((r) => r.data.data)
/** POST /api/electrovannes/{id}/fermer */
electrovannesService.fermer = (id) => http.post(`/electrovannes/${id}/fermer`).then((r) => r.data.data)
