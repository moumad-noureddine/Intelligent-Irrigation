import http from './http.js'

export const zonesService = {
  /** GET /api/zones */
  list: () => http.get('/zones').then((r) => r.data.data),
  /** GET /api/zones/{id} */
  get: (id) => http.get(`/zones/${id}`).then((r) => r.data.data),
}
