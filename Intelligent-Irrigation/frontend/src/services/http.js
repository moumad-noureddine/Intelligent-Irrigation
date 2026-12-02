import axios from 'axios'
import { API_URL } from '@/config/app.js'
import { tokenStorage } from './tokenStorage.js'

/** Shared Axios instance used by every API service. */
const http = axios.create({
  baseURL: API_URL,
  headers: { Accept: 'application/json' },
  timeout: 15000,
})

// Attach the Sanctum token to every request.
http.interceptors.request.use((config) => {
  const token = tokenStorage.get()
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

// A 401 means the token is missing, expired or revoked: notify the app.
http.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401 && tokenStorage.get()) {
      tokenStorage.clear()
      window.dispatchEvent(new Event('auth:expired'))
    }
    return Promise.reject(error)
  },
)

export default http
