import { NavLink } from 'react-router'
import { X } from 'lucide-react'
import Brand from './Brand.jsx'
import { navigationFor } from './navigation.js'
import { useAuth } from '@/contexts/AuthContext.jsx'

export default function Sidebar({ open, onClose }) {
  const { user } = useAuth()
  const navigation = navigationFor(user?.role)

  return (
    <>
      {/* Mobile backdrop */}
      <div
        className={`fixed inset-0 z-30 bg-leaf-900/40 backdrop-blur-[1px] transition-opacity lg:hidden ${open ? 'opacity-100' : 'pointer-events-none opacity-0'}`}
        onClick={onClose}
        aria-hidden="true"
      />
      <aside
        className={`fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-leaf-900 transition-transform duration-200 lg:translate-x-0 ${open ? 'translate-x-0' : '-translate-x-full'}`}
      >
        <div className="flex h-16 items-center justify-between px-5">
          <Brand />
          <button onClick={onClose} className="rounded-md p-1.5 text-leaf-200 hover:bg-white/10 lg:hidden" aria-label="Fermer le menu">
            <X className="size-5" />
          </button>
        </div>

        <nav className="flex-1 space-y-6 overflow-y-auto px-3 py-4">
          {navigation.map((group) => (
            <div key={group.title}>
              <p className="px-3 pb-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-leaf-200/60">{group.title}</p>
              <ul className="space-y-0.5">
                {group.items.map(({ to, label, icon: Icon, end, soon }) => (
                  <li key={to}>
                    <NavLink
                      to={to}
                      end={end}
                      onClick={onClose}
                      className={({ isActive }) =>
                        `group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors ${
                          isActive ? 'bg-white/10 text-white' : 'text-leaf-100/75 hover:bg-white/5 hover:text-white'
                        }`
                      }
                    >
                      <Icon className="size-[18px] shrink-0" strokeWidth={1.8} />
                      <span className="flex-1">{label}</span>
                      {soon && <span className="rounded bg-white/10 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-leaf-200/70">bientôt</span>}
                    </NavLink>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </nav>

        <div className="border-t border-white/10 px-5 py-4 text-xs text-leaf-200/60">
          Projet PWD · FS Agadir · 2026/2027
        </div>
      </aside>
    </>
  )
}
