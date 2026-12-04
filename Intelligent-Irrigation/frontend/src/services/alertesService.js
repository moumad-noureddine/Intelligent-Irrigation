import http from './http.js'
import { cleanParams } from './query.js'

export const alertesService = {
  list: (params) => http.get('/alertes', { params: cleanParams(params) }).then((r) => r.data),
  acquitter: (id) => http.patch(`/alertes/${id}/acquitter`).then((r) => r.data.data),
  acquitterTout: () => http.post('/alertes/acquitter-tout').then((r) => r.data),
}
