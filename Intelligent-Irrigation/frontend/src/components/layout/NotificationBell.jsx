import { useCallback, useEffect, useRef, useState } from 'react'
import { Link } from 'react-router'
import { Bell, CalendarClock, CheckCircle2, AlertTriangle } from 'lucide-react'
import { notificationsService } from '@/services/notificationsService.js'
import { formatRelative } from '@/utils/format.js'

const icons = { IRRIGATION_PROGRAMMEE: CalendarClock, IRRIGATION_TERMINEE: CheckCircle2 }
const tones = { CRITIQUE: 'text-alert-500', AVERTISSEMENT: 'text-soil-500', INFO: 'text-water-500' }

/** In-app notifications (canal PUSH), refreshed every 60 s. */
export default function NotificationBell() {
  const [open, setOpen] = useState(false)
  const [state, setState] = useState({ data: [], non_lues: 0 })
  const ref = useRef(null)

  const load = useCallback(() => notificationsService.list({ limit: 8 }).then(setState).catch(() => {}), [])

  useEffect(() => {
    load()
    const id = setInterval(load, 60000)
    return () => clearInterval(id)
  }, [load])

  useEffect(() => {
    const close = (e) => ref.current && !ref.current.contains(e.target) && setOpen(false)
    document.addEventListener('mousedown', close)
    return () => document.removeEventListener('mousedown', close)
  }, [])

  async function read(n) {
    if (!n.lue) {
      await notificationsService.marquerLue(n.id)
      load()
    }
  }

  return (
    <div className="relative" ref={ref}>
      <button onClick={() => setOpen(!open)} className="relative rounded-lg p-2 text-muted hover:bg-white hover:text-ink" aria-label={`Notifications (${state.non_lues} non lues)`}>
        <Bell className="size-5" />
        {state.non_lues > 0 && (
          <span className="absolute right-1 top-1 flex min-w-4 items-center justify-center rounded-full bg-alert-500 px-1 text-[10px] font-semibold leading-4 text-white">
            {state.non_lues > 9 ? '9+' : state.non_lues}
          </span>
        )}
      </button>
      {open && (
        <div className="absolute right-0 mt-2 w-[22rem] max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-line bg-surface shadow-lg">
          <div className="flex items-center justify-between border-b border-line px-4 py-3">
            <p className="text-sm font-semibold">Notifications</p>
            {state.non_lues > 0 && (
              <button onClick={async () => { await notificationsService.toutLire(); load() }} className="text-xs font-medium text-leaf-600 hover:underline">Tout marquer comme lu</button>
            )}
          </div>
          {state.data.length === 0 ? (
            <p className="px-4 py-8 text-center text-sm text-muted">Aucune notification.</p>
          ) : (
            <ul className="max-h-96 divide-y divide-line overflow-y-auto">
              {state.data.map((n) => {
                const Icon = icons[n.alerte?.type] ?? AlertTriangle
                return (
                  <li key={n.id}>
                    <button onClick={() => read(n)} className={`flex w-full gap-3 px-4 py-3 text-left hover:bg-canvas/70 ${n.lue ? '' : 'bg-leaf-50/40'}`}>
                      <Icon className={`mt-0.5 size-4 shrink-0 ${tones[n.alerte?.gravite]}`} />
                      <span className="min-w-0 flex-1">
                        <span className={`block text-sm ${n.lue ? 'text-muted' : 'text-ink'}`}>{n.alerte?.message}</span>
                        <span className="mt-0.5 block text-xs text-faint">{n.alerte?.parcelle?.nom} · {formatRelative(n.date_envoi)}</span>
                      </span>
                      {!n.lue && <span className="mt-1.5 size-2 shrink-0 rounded-full bg-leaf-500" />}
                    </button>
                  </li>
                )
              })}
            </ul>
          )}
          <Link to="/alertes" onClick={() => setOpen(false)} className="block border-t border-line px-4 py-2.5 text-center text-xs font-medium text-leaf-600 hover:bg-canvas">
            Voir toutes les alertes
          </Link>
        </div>
      )}
    </div>
  )
}
