import http from './http.js'
import { cleanParams } from './query.js'

/** REST client for /api/programmations. */
export const programmationsService = {
  list: (params) => http.get('/programmations', { params: cleanParams(params) }).then((r) => r.data),
  get: (id) => http.get(`/programmations/${id}`).then((r) => r.data.data),
  create: (payload) => http.post('/programmations', payload).then((r) => r.data.data),
  update: (id, payload) => http.put(`/programmations/${id}`, payload).then((r) => r.data.data),
  remove: (id) => http.delete(`/programmations/${id}`),
}

/** PATCH /api/programmations/{id}/annuler */
programmationsService.annuler = (id) => http.patch(`/programmations/${id}/annuler`).then((r) => r.data.data)
