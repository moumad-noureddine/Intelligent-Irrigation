import { useEffect, useRef, useState } from 'react'
import { LogOut, ChevronDown, UserRound } from 'lucide-react'
import { Link, useNavigate } from 'react-router'
import { useAuth } from '@/contexts/AuthContext.jsx'

export default function UserMenu() {
  const { user, logout } = useAuth()
  const navigate = useNavigate()
  const [open, setOpen] = useState(false)
  const ref = useRef(null)

  useEffect(() => {
    const close = (e) => ref.current && !ref.current.contains(e.target) && setOpen(false)
    document.addEventListener('mousedown', close)
    return () => document.removeEventListener('mousedown', close)
  }, [])

  if (!user) return null
  const initials = `${user.prenom?.[0] ?? ''}${user.nom?.[0] ?? ''}`.toUpperCase()

  async function handleLogout() {
    await logout()
    navigate('/connexion', { replace: true })
  }

  return (
    <div className="relative" ref={ref}>
      <button onClick={() => setOpen(!open)} className="flex items-center gap-2.5 rounded-lg py-1 pl-1 pr-2 hover:bg-white" aria-haspopup="menu" aria-expanded={open}>
        <span className="flex size-8 items-center justify-center rounded-full bg-leaf-500 text-xs font-semibold text-white">{initials}</span>
        <span className="hidden text-left leading-tight sm:block">
          <span className="block text-sm font-medium text-ink">{user.nom_complet}</span>
          <span className="block text-xs capitalize text-muted">{user.role}</span>
        </span>
        <ChevronDown className="size-4 text-faint" />
      </button>
      {open && (
        <div className="absolute right-0 mt-2 w-56 overflow-hidden rounded-xl border border-line bg-surface py-1 shadow-lg" role="menu">
          <div className="border-b border-line px-4 py-3">
            <p className="truncate text-sm font-medium">{user.nom_complet}</p>
            <p className="truncate text-xs text-muted">{user.email}</p>
          </div>
          <Link to="/profil" onClick={() => setOpen(false)} className="flex w-full items-center gap-2.5 px-4 py-2.5 text-sm text-ink hover:bg-canvas" role="menuitem">
            <UserRound className="size-4" /> Mon profil
          </Link>
          <button onClick={handleLogout} className="flex w-full items-center gap-2.5 px-4 py-2.5 text-sm text-alert-700 hover:bg-alert-50" role="menuitem">
            <LogOut className="size-4" /> Se déconnecter
          </button>
        </div>
      )}
    </div>
  )
}
