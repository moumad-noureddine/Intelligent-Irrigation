import http from './http.js'

export const culturesService = {
  /** GET /api/cultures */
  list: () => http.get('/cultures').then((r) => r.data.data),
}
