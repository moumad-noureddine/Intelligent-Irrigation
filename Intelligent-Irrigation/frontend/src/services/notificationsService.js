import http from './http.js'

export const notificationsService = {
  /** GET /api/notifications → { data, non_lues } */
  list: (params) => http.get('/notifications', { params }).then((r) => r.data),
  marquerLue: (id) => http.patch(`/notifications/${id}/lue`).then((r) => r.data.data),
  toutLire: () => http.post('/notifications/tout-lire').then((r) => r.data),
}
