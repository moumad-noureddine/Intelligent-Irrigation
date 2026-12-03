import { useState } from 'react'
import { errorMessage, fieldErrors } from '@/utils/format.js'

/** Minimal form state helper mapping Laravel 422 errors to fields. */
export default function useForm(initial) {
  const [values, setValues] = useState(initial)
  const [errors, setErrors] = useState({})
  const [message, setMessage] = useState(null)
  const [submitting, setSubmitting] = useState(false)

  const set = (name, value) => setValues((v) => ({ ...v, [name]: value }))
  const bind = (name) => ({
    id: name,
    name,
    value: values[name] ?? '',
    error: errors[name],
    onChange: (e) => set(name, e.target.type === 'checkbox' ? e.target.checked : e.target.value),
  })

  const submit = (action) => async (e) => {
    e?.preventDefault()
    setSubmitting(true)
    setErrors({})
    setMessage(null)
    try {
      return await action(values)
    } catch (error) {
      const fields = fieldErrors(error)
      setErrors(fields)
      setMessage(Object.keys(fields).length ? 'Veuillez corriger les champs signalés.' : errorMessage(error))
      return undefined
    } finally {
      setSubmitting(false)
    }
  }

  return { values, set, setValues, errors, message, submitting, bind, submit }
}
