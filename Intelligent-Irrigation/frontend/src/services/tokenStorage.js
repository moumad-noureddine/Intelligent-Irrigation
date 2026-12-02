const KEY = 'ii_token'

/** Persist the Sanctum bearer token in localStorage. */
export const tokenStorage = {
  get: () => localStorage.getItem(KEY),
  set: (token) => localStorage.setItem(KEY, token),
  clear: () => localStorage.removeItem(KEY),
}
