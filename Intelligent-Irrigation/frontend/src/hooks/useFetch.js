import { useCallback, useEffect, useState } from 'react'

/**
 * Run an async loader and expose { data, loading, error, reload }.
 * `deps` re-triggers the request (e.g. filters).
 */
export default function useFetch(loader, deps = []) {
  const [data, setData] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)

  // eslint-disable-next-line react-hooks/exhaustive-deps
  const run = useCallback(loader, deps)

  const reload = useCallback(() => {
    let active = true
    setLoading(true)
    setError(null)
    run()
      .then((result) => active && setData(result))
      .catch((e) => active && setError(e))
      .finally(() => active && setLoading(false))
    return () => {
      active = false
    }
  }, [run])

  useEffect(() => reload(), [reload])

  return { data, loading, error, reload, setData }
}
