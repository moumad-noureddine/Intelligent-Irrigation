import { Navigate, Outlet } from 'react-router'
import { useAuth } from '@/contexts/AuthContext.jsx'
import { FullPageLoader } from './ProtectedRoute.jsx'

/** Login/registration pages are only for visitors. */
export default function GuestRoute() {
  const { isAuthenticated, initializing } = useAuth()

  if (initializing) return <FullPageLoader />
  if (isAuthenticated) return <Navigate to="/" replace />
  return <Outlet />
}
