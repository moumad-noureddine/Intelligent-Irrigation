import { Pencil, Trash2 } from 'lucide-react'

/** Edit / delete icon buttons used in table rows. */
export default function RowActions({ onEdit, onDelete }) {
  const stop = (fn) => (e) => {
    e.stopPropagation()
    fn()
  }
  return (
    <div className="flex justify-end gap-1">
      {onEdit && (
        <button onClick={stop(onEdit)} className="rounded-md p-1.5 text-faint hover:bg-leaf-50 hover:text-leaf-600" aria-label="Modifier" title="Modifier">
          <Pencil className="size-4" />
        </button>
      )}
      {onDelete && (
        <button onClick={stop(onDelete)} className="rounded-md p-1.5 text-faint hover:bg-alert-50 hover:text-alert-500" aria-label="Supprimer" title="Supprimer">
          <Trash2 className="size-4" />
        </button>
      )}
    </div>
  )
}
