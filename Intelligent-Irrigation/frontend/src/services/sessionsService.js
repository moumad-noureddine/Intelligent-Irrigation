import http from './http.js'
import { cleanParams } from './query.js'

/** REST client for /api/sessions (irrigation operations). */
export const sessionsService = {
  list: (params) => http.get('/sessions', { params: cleanParams(params) }).then((r) => r.data),
  create: (payload) => http.post('/sessions', payload).then((r) => r.data.data),
  terminer: (id, payload = {}) => http.post(`/sessions/${id}/terminer`, payload).then((r) => r.data.data),
  interrompre: (id) => http.post(`/sessions/${id}/interrompre`).then((r) => r.data.data),
}
