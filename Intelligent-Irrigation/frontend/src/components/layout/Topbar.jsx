import { Menu } from 'lucide-react'

export default function Topbar({ onMenu }) {
  return (
    <header className="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-line bg-canvas/85 px-4 backdrop-blur sm:px-6 lg:px-8">
      <button onClick={onMenu} className="rounded-md p-2 text-muted hover:bg-white lg:hidden" aria-label="Ouvrir le menu">
        <Menu className="size-5" />
      </button>
      <p className="text-sm text-muted">
        Exploitation <span className="text-faint">/</span> <span className="font-medium text-ink">Espace de travail</span>
      </p>
    </header>
  )
}
