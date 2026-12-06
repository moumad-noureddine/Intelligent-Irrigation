import http from './http.js'
import { cleanParams } from './query.js'

/** Administration endpoints (role administrateur). */
export const adminService = {
  utilisateurs: (params) => http.get('/admin/utilisateurs', { params: cleanParams(params) }).then((r) => r.data),
  modifierUtilisateur: (id, payload) => http.patch(`/admin/utilisateurs/${id}`, payload).then((r) => r.data.data),
  journaux: (params) => http.get('/admin/journaux', { params: cleanParams(params) }).then((r) => r.data),
}
