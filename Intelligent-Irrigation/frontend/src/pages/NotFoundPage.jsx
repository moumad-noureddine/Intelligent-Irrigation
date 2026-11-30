import { Link } from 'react-router'

export default function NotFoundPage() {
  return (
    <div className="flex min-h-[60vh] flex-col items-center justify-center text-center">
      <p className="font-mono text-sm text-leaf-500">404</p>
      <h1 className="mt-2 text-2xl font-semibold">Page introuvable</h1>
      <p className="mt-2 text-sm text-muted">La page demandée n'existe pas.</p>
      <Link to="/" className="mt-6 text-sm font-medium text-leaf-600 hover:underline">
        Retour au tableau de bord
      </Link>
    </div>
  )
}
