import { KeyRound, Save } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card, CardHeader } from '@/components/ui/Card.jsx'
import Button from '@/components/ui/Button.jsx'
import Alert from '@/components/ui/Alert.jsx'
import { Field, Input } from '@/components/ui/FormField.jsx'
import useForm from '@/hooks/useForm.js'
import { useAuth } from '@/contexts/AuthContext.jsx'
import { useToast } from '@/contexts/ToastContext.jsx'
import { authService } from '@/services/authService.js'

/** Use case « Gérer son profil ». */
export default function ProfilePage() {
  const { user, setUser } = useAuth()
  const notify = useToast()
  const profil = useForm({
    prenom: user.prenom ?? '', nom: user.nom ?? '', email: user.email ?? '', telephone: user.telephone ?? '',
    nom_exploitation: user.nom_exploitation ?? '', adresse: user.adresse ?? '',
  })
  const mdp = useForm({ mot_de_passe_actuel: '', password: '', password_confirmation: '' })

  const saveProfil = profil.submit(async (v) => {
    setUser(await authService.updateProfile(v))
    notify('Profil mis à jour.')
  })
  const saveMdp = mdp.submit(async (v) => {
    const r = await authService.updatePassword(v)
    mdp.setValues({ mot_de_passe_actuel: '', password: '', password_confirmation: '' })
    notify(r.message)
  })

  return (
    <>
      <PageHeader eyebrow="Compte" title="Mon profil" description={`Compte ${user.role} créé le ${new Date(user.created_at).toLocaleDateString('fr-FR')}.`} />
      <div className="grid gap-5 lg:grid-cols-5">
        <Card className="lg:col-span-3">
          <CardHeader title="Informations personnelles" />
          <form onSubmit={saveProfil} className="grid gap-4 p-5 sm:grid-cols-2" noValidate>
            {profil.message && <Alert tone="error" className="sm:col-span-2">{profil.message}</Alert>}
            <Field label="Prénom" htmlFor="prenom" error={profil.errors.prenom} required><Input {...profil.bind('prenom')} /></Field>
            <Field label="Nom" htmlFor="nom" error={profil.errors.nom} required><Input {...profil.bind('nom')} /></Field>
            <Field label="Adresse e-mail" htmlFor="email" error={profil.errors.email} required><Input {...profil.bind('email')} type="email" /></Field>
            <Field label="Téléphone" htmlFor="telephone" error={profil.errors.telephone}><Input {...profil.bind('telephone')} /></Field>
            <Field label="Exploitation" htmlFor="nom_exploitation" error={profil.errors.nom_exploitation}><Input {...profil.bind('nom_exploitation')} /></Field>
            <Field label="Adresse" htmlFor="adresse" error={profil.errors.adresse}><Input {...profil.bind('adresse')} /></Field>
            <div className="sm:col-span-2"><Button type="submit" icon={Save} loading={profil.submitting}>Enregistrer</Button></div>
          </form>
        </Card>
        <Card className="lg:col-span-2">
          <CardHeader title="Mot de passe" subtitle="Les autres sessions seront déconnectées." />
          <form onSubmit={saveMdp} className="space-y-4 p-5" noValidate>
            {mdp.message && <Alert tone="error">{mdp.message}</Alert>}
            <Field label="Mot de passe actuel" htmlFor="mot_de_passe_actuel" error={mdp.errors.mot_de_passe_actuel} required><Input {...mdp.bind('mot_de_passe_actuel')} type="password" autoComplete="current-password" /></Field>
            <Field label="Nouveau mot de passe" htmlFor="password" error={mdp.errors.password} required><Input {...mdp.bind('password')} type="password" autoComplete="new-password" /></Field>
            <Field label="Confirmation" htmlFor="password_confirmation" required><Input {...mdp.bind('password_confirmation')} type="password" autoComplete="new-password" /></Field>
            <Button type="submit" variant="secondary" icon={KeyRound} loading={mdp.submitting}>Changer le mot de passe</Button>
          </form>
        </Card>
      </div>
    </>
  )
}
