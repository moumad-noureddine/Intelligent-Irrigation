import { useState } from 'react'
import { Link, useLocation, useNavigate } from 'react-router'
import { LogIn } from 'lucide-react'
import { useAuth } from '@/contexts/AuthContext.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input } from '@/components/ui/FormField.jsx'
import { errorMessage, fieldErrors } from '@/utils/format.js'

export default function LoginPage() {
  const { login } = useAuth()
  const navigate = useNavigate()
  const location = useLocation()
  const [form, setForm] = useState({ email: '', password: '' })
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
      const user = await login(form)
      navigate(user.role === 'administrateur' ? '/admin/utilisateurs' : (location.state?.from?.pathname ?? '/'), { replace: true })
    } catch (error) {
      const fields = fieldErrors(error)
      setErrors(fields)
      if (!Object.keys(fields).length) setMessage(errorMessage(error))
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <>
      <h1 className="text-2xl font-semibold tracking-tight">Connexion</h1>
      <p className="mt-1.5 text-sm text-muted">Accédez au pilotage de votre exploitation.</p>

      <form onSubmit={submit} className="mt-8 space-y-5" noValidate>
        {message && <Alert tone="error">{message}</Alert>}
        <Field label="Adresse e-mail" htmlFor="email" error={errors.email}>
          <Input id="email" name="email" type="email" autoComplete="email" value={form.email} onChange={update} error={errors.email} placeholder="vous@exemple.ma" />
        </Field>
        <Field
          label={
            <span className="flex items-center justify-between">
              Mot de passe
              <Link to="/mot-de-passe-oublie" className="text-xs font-normal text-leaf-600 hover:underline">Mot de passe oublié ?</Link>
            </span>
          }
          htmlFor="password"
          error={errors.password}
        >
          <Input id="password" name="password" type="password" autoComplete="current-password" value={form.password} onChange={update} error={errors.password} />
        </Field>
        <Button type="submit" size="lg" className="w-full" loading={submitting} icon={LogIn}>
          Se connecter
        </Button>
      </form>

      <p className="mt-8 text-center text-sm text-muted">
        Pas encore de compte ?{' '}
        <Link to="/inscription" className="font-medium text-leaf-600 hover:underline">
          Créer un compte
        </Link>
      </p>
    </>
  )
}
