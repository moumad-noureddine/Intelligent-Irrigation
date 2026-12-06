import { useState } from 'react'
import { Link, useSearchParams } from 'react-router'
import { KeyRound } from 'lucide-react'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input } from '@/components/ui/FormField.jsx'
import useForm from '@/hooks/useForm.js'
import { authService } from '@/services/authService.js'

/** Use case « Réinitialiser le mot de passe » — step 2 (link received by e-mail). */
export default function ResetPasswordPage() {
  const [params] = useSearchParams()
  const [done, setDone] = useState(null)
  const form = useForm({ token: params.get('token') ?? '', email: params.get('email') ?? '', password: '', password_confirmation: '' })
  const submit = form.submit(async (v) => setDone((await authService.resetPassword(v)).message))

  return (
    <>
      <h1 className="text-2xl font-semibold tracking-tight">Nouveau mot de passe</h1>
      {done ? (
        <Alert tone="success" className="mt-8">{done}</Alert>
      ) : (
        <form onSubmit={submit} className="mt-8 space-y-4" noValidate>
          {form.message && <Alert tone="error">{form.message}</Alert>}
          <Field label="Adresse e-mail" htmlFor="email" error={form.errors.email}><Input {...form.bind('email')} type="email" /></Field>
          <Field label="Nouveau mot de passe" htmlFor="password" error={form.errors.password}><Input {...form.bind('password')} type="password" autoComplete="new-password" /></Field>
          <Field label="Confirmation" htmlFor="password_confirmation"><Input {...form.bind('password_confirmation')} type="password" autoComplete="new-password" /></Field>
          <Button type="submit" size="lg" className="w-full" icon={KeyRound} loading={form.submitting}>Réinitialiser</Button>
        </form>
      )}
      <p className="mt-8 text-center text-sm text-muted"><Link to="/connexion" className="font-medium text-leaf-600 hover:underline">Aller à la connexion</Link></p>
    </>
  )
}
