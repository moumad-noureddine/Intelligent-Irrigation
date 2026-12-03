import { ChevronLeft, ChevronRight } from 'lucide-react'

/** Pagination bar driven by the Laravel paginator `meta`. */
export default function Pagination({ meta, onPage }) {
  if (!meta || meta.total === 0) return null
  const { current_page: page, last_page: last, from, to, total } = meta

  return (
    <div className="flex items-center justify-between gap-3 border-t border-line px-5 py-3 text-sm text-muted">
      <p>
        <span className="font-medium text-ink">{from}</span>–<span className="font-medium text-ink">{to}</span> sur{' '}
        <span className="font-medium text-ink">{total}</span>
      </p>
      <div className="flex items-center gap-1">
        <button disabled={page <= 1} onClick={() => onPage(page - 1)} className="rounded-md p-1.5 hover:bg-canvas disabled:opacity-40" aria-label="Page précédente">
          <ChevronLeft className="size-4" />
        </button>
        <span className="px-2 font-mono text-xs">
          {page} / {last}
        </span>
        <button disabled={page >= last} onClick={() => onPage(page + 1)} className="rounded-md p-1.5 hover:bg-canvas disabled:opacity-40" aria-label="Page suivante">
          <ChevronRight className="size-4" />
        </button>
      </div>
    </div>
  )
}
