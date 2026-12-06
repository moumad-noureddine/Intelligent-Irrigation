import http from './http.js'

export const rapportsService = {
  list: (params) => http.get('/rapports', { params }).then((r) => r.data),
  create: (payload) => http.post('/rapports', payload).then((r) => r.data.data),
  remove: (id) => http.delete(`/rapports/${id}`),
  /** GET /api/rapports/{id}/telecharger — downloads the generated file (Blob). */
  async telecharger(rapport) {
    const response = await http.get(`/rapports/${rapport.id}/telecharger`, { responseType: 'blob' })
    const url = URL.createObjectURL(response.data)
    const a = document.createElement('a')
    a.href = url
    a.download = `rapport-irrigation-${rapport.periode_debut}-${rapport.periode_fin}.${rapport.format.toLowerCase()}`
    a.click()
    URL.revokeObjectURL(url)
  },
}
