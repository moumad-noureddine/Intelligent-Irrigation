import { useState } from 'react'
import { Link } from 'react-router'
import { Mail } from 'lucide-react'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input } from '@/components/ui/FormField.jsx'
import useForm from '@/hooks/useForm.js'
import { authService } from '@/services/authService.js'

/** Use case « Réinitialiser le mot de passe » — step 1. */
export default function ForgotPasswordPage() {
  const [sent, setSent] = useState(null)
  const form = useForm({ email: '' })
  const submit = form.submit(async ({ email }) => setSent((await authService.forgotPassword(email)).message))

  return (
    <>
      <h1 className="text-2xl font-semibold tracking-tight">Mot de passe oublié</h1>
      <p className="mt-1.5 text-sm text-muted">Saisissez votre adresse : un lien de réinitialisation vous sera envoyé.</p>
      {sent ? (
        <Alert tone="success" className="mt-8">
          {sent}
          <span className="mt-1 block text-xs opacity-80">En développement (MAIL_MAILER=log), le lien figure dans le journal Laravel.</span>
        </Alert>
      ) : (
        <form onSubmit={submit} className="mt-8 space-y-5" noValidate>
          {form.message && <Alert tone="error">{form.message}</Alert>}
          <Field label="Adresse e-mail" htmlFor="email" error={form.errors.email}>
            <Input {...form.bind('email')} type="email" autoComplete="email" />
          </Field>
          <Button type="submit" size="lg" className="w-full" icon={Mail} loading={form.submitting}>Envoyer le lien</Button>
        </form>
      )}
      <p className="mt-8 text-center text-sm text-muted">
        <Link to="/connexion" className="font-medium text-leaf-600 hover:underline">Retour à la connexion</Link>
      </p>
    </>
  )
}
