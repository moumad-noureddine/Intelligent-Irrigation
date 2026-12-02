import { useState } from 'react'
import { Link, useNavigate } from 'react-router'
import { UserPlus } from 'lucide-react'
import { useAuth } from '@/contexts/AuthContext.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input } from '@/components/ui/FormField.jsx'
import { errorMessage, fieldErrors } from '@/utils/format.js'

const initial = { prenom: '', nom: '', email: '', nom_exploitation: '', password: '', password_confirmation: '' }

export default function RegisterPage() {
  const { register } = useAuth()
  const navigate = useNavigate()
  const [form, setForm] = useState(initial)
  const [errors, setErrors] = useState({})
  const [message, setMessage] = useState(null)
  const [submitting, setSubmitting] = useState(false)

  const update = (e) => setForm({ ...form, [e.target.name]: e.target.value })

  async function submit(e) {
    e.preventDefault()
    setSubmitting(true)
    setErrors({})
    setMessage(null)
    try {
      await register(form)
      navigate('/', { replace: true })
    } catch (error) {
      const fields = fieldErrors(error)
      setErrors(fields)
      if (!Object.keys(fields).length) setMessage(errorMessage(error))
    } finally {
      setSubmitting(false)
    }
  }

  const field = (name, label, props = {}) => (
    <Field label={label} htmlFor={name} error={errors[name]} required={props.required}>
      <Input id={name} name={name} value={form[name]} onChange={update} error={errors[name]} {...props} />
    </Field>
  )

  return (
    <>
      <h1 className="text-2xl font-semibold tracking-tight">Créer un compte</h1>
      <p className="mt-1.5 text-sm text-muted">Inscription réservée aux exploitants agricoles.</p>

      <form onSubmit={submit} className="mt-8 space-y-4" noValidate>
        {message && <Alert tone="error">{message}</Alert>}
        <div className="grid gap-4 sm:grid-cols-2">
          {field('prenom', 'Prénom', { required: true, autoComplete: 'given-name' })}
          {field('nom', 'Nom', { required: true, autoComplete: 'family-name' })}
        </div>
        {field('email', 'Adresse e-mail', { type: 'email', required: true, autoComplete: 'email' })}
        {field('nom_exploitation', "Nom de l'exploitation", { placeholder: 'Ex. Domaine Argana Souss' })}
        {field('password', 'Mot de passe', { type: 'password', required: true, autoComplete: 'new-password' })}
        {field('password_confirmation', 'Confirmation', { type: 'password', required: true, autoComplete: 'new-password' })}
        <p className="text-xs text-muted">8 caractères minimum, avec au moins une lettre et un chiffre.</p>
        <Button type="submit" size="lg" className="w-full" loading={submitting} icon={UserPlus}>
          Créer mon compte
        </Button>
      </form>

      <p className="mt-8 text-center text-sm text-muted">
        Déjà inscrit ?{' '}
        <Link to="/connexion" className="font-medium text-leaf-600 hover:underline">
          Se connecter
        </Link>
      </p>
    </>
  )
}
