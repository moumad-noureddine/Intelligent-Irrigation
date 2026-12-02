import http from './http.js'

export const authService = {
  /** POST /api/auth/login → { user, token } */
  login: (credentials) => http.post('/auth/login', credentials).then((r) => r.data),
  /** POST /api/auth/register → { user, token } */
  register: (payload) => http.post('/auth/register', payload).then((r) => r.data),
  /** GET /api/auth/me → user */
  me: () => http.get('/auth/me').then((r) => r.data.data),
  /** POST /api/auth/logout */
  logout: () => http.post('/auth/logout'),
}
