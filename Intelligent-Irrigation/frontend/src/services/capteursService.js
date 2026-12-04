import http from './http.js'
import { cleanParams } from './query.js'

/** REST client for /api/capteurs. */
export const capteursService = {
  list: (params) => http.get('/capteurs', { params: cleanParams(params) }).then((r) => r.data),
  get: (id) => http.get(`/capteurs/${id}`).then((r) => r.data.data),
  create: (payload) => http.post('/capteurs', payload).then((r) => r.data.data),
  update: (id, payload) => http.put(`/capteurs/${id}`, payload).then((r) => r.data.data),
  remove: (id) => http.delete(`/capteurs/${id}`),
}

/** GET /api/capteurs/{id}/mesures?periode=24h|7j|30j → { data, stats } */
capteursService.mesures = (id, periode = '7j') => http.get(`/capteurs/${id}/mesures`, { params: { periode } }).then((r) => r.data)
/** POST /api/capteurs/{id}/mesures — manual reading */
capteursService.ajouterMesure = (id, payload) => http.post(`/capteurs/${id}/mesures`, payload).then((r) => r.data)
