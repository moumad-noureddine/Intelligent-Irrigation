import { Navigate, Outlet } from 'react-router'
import { useAuth } from '@/contexts/AuthContext.jsx'

/** Restricts nested routes to one role; other users are sent to their home page. */
export default function RoleRoute({ role }) {
  const { user } = useAuth()
  if (user?.role !== role) return <Navigate to={user?.role === 'administrateur' ? '/admin/utilisateurs' : '/'} replace />
  return <Outlet />
}
