import http from './http.js'

export const dashboardService = {
  /** GET /api/dashboard */
  get: () => http.get('/dashboard').then((r) => r.data),
}

export const simulationService = {
  /** POST /api/simulation/mesures — generates SIMULATED readings (no physical sensor). */
  mesures: () => http.post('/simulation/mesures').then((r) => r.data),
  /** POST /api/simulation/cycle — runs one cycle of the irrigation engine. */
  cycle: () => http.post('/simulation/cycle').then((r) => r.data),
}
