import axios from 'axios'
import { API_URL } from '@/config/app.js'

/** Shared Axios instance used by every API service. */
const http = axios.create({
  baseURL: API_URL,
  headers: { Accept: 'application/json' },
  timeout: 15000,
})

export default http
