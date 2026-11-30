import http from './http.js'

/** GET /api/health — API and database status. */
export async function fetchHealth() {
  const { data } = await http.get('/health')
  return data
}
