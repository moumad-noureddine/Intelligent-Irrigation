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

/** PUT /api/auth/profile */
authService.updateProfile = (payload) => http.put('/auth/profile', payload).then((r) => r.data.data)
/** PUT /api/auth/password */
authService.updatePassword = (payload) => http.put('/auth/password', payload).then((r) => r.data)

/** POST /api/auth/forgot-password */
authService.forgotPassword = (email) => http.post('/auth/forgot-password', { email }).then((r) => r.data)
/** POST /api/auth/reset-password */
authService.resetPassword = (payload) => http.post('/auth/reset-password', payload).then((r) => r.data)
