import { useState } from 'react'
import useFetch from './useFetch.js'

/**
 * Paginated + filtered list backed by a Laravel paginator
 * ({ data, meta: { current_page, last_page, total, ... } }).
 */
export default function useList(fetcher, initial = {}) {
  const [params, setParams] = useState({ page: 1, ...initial })
  const { data, loading, error, reload } = useFetch(() => fetcher(params), [JSON.stringify(params)])

  const setParam = (key, value) => setParams((p) => ({ ...p, [key]: value, page: key === 'page' ? value : 1 }))

  return { rows: data?.data ?? [], meta: data?.meta, raw: data, params, setParam, setParams, loading, error, reload }
}
