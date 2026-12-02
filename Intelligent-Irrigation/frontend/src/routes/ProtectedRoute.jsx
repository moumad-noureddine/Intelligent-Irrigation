import { Navigate, Outlet, useLocation } from 'react-router'
import { useAuth } from '@/contexts/AuthContext.jsx'
import Spinner from '@/components/ui/Spinner.jsx'

export function FullPageLoader() {
  return (
    <div className="flex min-h-screen items-center justify-center gap-3 text-sm text-muted">
      <Spinner /> Chargement de la session…
    </div>
  )
}

/** Only authenticated users may render the nested routes. */
export default function ProtectedRoute() {
  const { isAuthenticated, initializing } = useAuth()
  const location = useLocation()

  if (initializing) return <FullPageLoader />
  if (!isAuthenticated) return <Navigate to="/connexion" replace state={{ from: location }} />
  return <Outlet />
}
