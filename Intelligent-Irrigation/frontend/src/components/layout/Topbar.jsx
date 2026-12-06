import { Menu } from 'lucide-react'
import { useAuth } from '@/contexts/AuthContext.jsx'
import UserMenu from './UserMenu.jsx'
import NotificationBell from './NotificationBell.jsx'

export default function Topbar({ onMenu }) {
  const { user } = useAuth()

  return (
    <header className="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-line bg-canvas/85 px-4 backdrop-blur sm:px-6 lg:px-8">
      <button onClick={onMenu} className="rounded-md p-2 text-muted hover:bg-white lg:hidden" aria-label="Ouvrir le menu">
        <Menu className="size-5" />
      </button>
      <p className="hidden text-sm text-muted sm:block">
        Exploitation <span className="text-faint">/</span>{' '}
        <span className="font-medium text-ink">{user?.nom_exploitation ?? 'Espace de travail'}</span>
      </p>
      <div className="ml-auto flex items-center gap-2">
        {user?.role === 'agriculteur' && <NotificationBell />}
        <UserMenu />
      </div>
    </header>
  )
}
